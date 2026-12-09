package handlers

import (
	"crypto/rand"
	"encoding/hex"
	"fmt"
	"strings"
	"time"

	"it-company-api/internal/dto"
	"it-company-api/internal/models"

	"github.com/go-playground/validator/v10"
	"github.com/gofiber/fiber/v2"
	"gorm.io/gorm"
)

type RfqHandler struct {
	DB       *gorm.DB
	Validate *validator.Validate
}

func NewRfqHandler(db *gorm.DB) *RfqHandler {
	return &RfqHandler{
		DB:       db,
		Validate: validator.New(),
	}
}

func (h *RfqHandler) Store(c *fiber.Ctx) error {
	var req dto.CreateRfqRequest
	if err := c.BodyParser(&req); err != nil {
		return dto.Error(c, fiber.StatusBadRequest, "Format JSON tidak valid", nil)
	}

	if err := h.Validate.Struct(req); err != nil {
		var errs []string
		for _, e := range err.(validator.ValidationErrors) {
			errs = append(errs, fmt.Sprintf("field '%s' gagal validasi '%s'", e.Field(), e.Tag()))
		}
		return dto.Error(c, fiber.StatusUnprocessableEntity, "Validasi gagal", errs)
	}

	if req.ProductID != nil {
		var count int64
		h.DB.Model(&models.Product{}).Where("id = ? AND is_active = ?", *req.ProductID, true).Count(&count)
		if count == 0 {
			return dto.Error(c, fiber.StatusUnprocessableEntity, "Produk yang dipilih tidak valid", nil)
		}
	}
	if req.ServiceID != nil {
		var count int64
		h.DB.Model(&models.Service{}).Where("id = ? AND is_active = ?", *req.ServiceID, true).Count(&count)
		if count == 0 {
			return dto.Error(c, fiber.StatusUnprocessableEntity, "Layanan yang dipilih tidak valid", nil)
		}
	}

	qty := req.Quantity
	if qty == 0 {
		qty = 1
	}
	source := req.Source
	if source == "" {
		source = "web"
	}
	ip := c.IP()

	inquiry := models.RfqInquiry{
		ReferenceCode: generateReferenceCode(),
		InquiryType:   req.InquiryType,
		ProductID:     req.ProductID,
		ServiceID:     req.ServiceID,
		CustomerName:  strings.TrimSpace(req.CustomerName),
		CompanyName:   req.CompanyName,
		Email:         strings.ToLower(strings.TrimSpace(req.Email)),
		PhoneWhatsApp: strings.TrimSpace(req.PhoneWhatsApp),
		Quantity:      qty,
		BudgetRange:   req.BudgetRange,
		Message:       strings.TrimSpace(req.Message),
		Status:        "pending",
		Source:        source,
		IPAddress:     &ip,
	}

	if err := h.DB.Create(&inquiry).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal menyimpan permintaan penawaran", nil)
	}

	return c.Status(fiber.StatusCreated).JSON(fiber.Map{
		"success": true,
		"message": "Permintaan penawaran berhasil dikirim. Tim sales kami akan segera menghubungi Anda.",
		"data": fiber.Map{
			"id":             inquiry.ID,
			"reference_code": inquiry.ReferenceCode,
			"status":         inquiry.Status,
			"created_at":     inquiry.CreatedAt,
		},
	})
}

func generateReferenceCode() string {
	b := make([]byte, 2)
	_, _ = rand.Read(b)
	return fmt.Sprintf("RFQ-%s-%s", time.Now().Format("20060102"), strings.ToUpper(hex.EncodeToString(b)))
}
