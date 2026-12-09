package handlers

import (
	"errors"
	"math"

	"it-company-api/internal/config"
	"it-company-api/internal/dto"
	"it-company-api/internal/models"

	"github.com/gofiber/fiber/v2"
	"gorm.io/gorm"
)

type ContentHandler struct {
	DB  *gorm.DB
	Cfg *config.AppConfig
}

func NewContentHandler(db *gorm.DB, cfg *config.AppConfig) *ContentHandler {
	return &ContentHandler{DB: db, Cfg: cfg}
}

func (h *ContentHandler) Services(c *fiber.Ctx) error {
	query := h.DB.Where("is_active = ?", true).Order("sort_order ASC, id ASC")

	if pillar := c.Query("pillar"); pillar != "" {
		query = query.Where("pillar = ?", pillar)
	}
	if c.Query("featured") == "true" {
		query = query.Where("is_featured = ?", true)
	}

	var services []models.Service
	if err := query.Find(&services).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat layanan", nil)
	}

	for i := range services {
		services[i].ThumbnailURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, services[i].Thumbnail)
	}

	return dto.Success(c, services)
}

func (h *ContentHandler) ServiceDetail(c *fiber.Ctx) error {
	var service models.Service
	err := h.DB.Where("slug = ? AND is_active = ?", c.Params("slug"), true).First(&service).Error
	if errors.Is(err, gorm.ErrRecordNotFound) {
		return dto.Error(c, fiber.StatusNotFound, "Layanan tidak ditemukan", nil)
	}
	if err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat detail layanan", nil)
	}
	service.ThumbnailURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, service.Thumbnail)
	return dto.Success(c, service)
}

func (h *ContentHandler) Portfolios(c *fiber.Ctx) error {
	page := max(c.QueryInt("page", 1), 1)
	perPage := c.QueryInt("per_page", 9)
	if perPage < 1 || perPage > 30 {
		perPage = 9
	}

	query := h.DB.Model(&models.Portfolio{}).
		Preload("Service").
		Where("is_active = ?", true)

	if industry := c.Query("industry"); industry != "" {
		query = query.Where("industry = ?", industry)
	}
	if serviceID := c.QueryInt("service_id", 0); serviceID > 0 {
		query = query.Where("service_id = ?", serviceID)
	}
	if c.Query("featured") == "true" {
		query = query.Where("is_featured = ?", true)
	}

	var total int64
	if err := query.Count(&total).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal menghitung portfolio", nil)
	}

	var portfolios []models.Portfolio
	offset := (page - 1) * perPage
	if err := query.Order("is_featured DESC, completed_at DESC").Limit(perPage).Offset(offset).Find(&portfolios).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat portfolio", nil)
	}

	for i := range portfolios {
		portfolios[i].ThumbnailURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, portfolios[i].Thumbnail)
	}

	return dto.Paginated(c, portfolios, dto.Meta{
		Page:       page,
		PerPage:    perPage,
		Total:      total,
		TotalPages: int(math.Ceil(float64(total) / float64(perPage))),
	})
}

func (h *ContentHandler) Testimonials(c *fiber.Ctx) error {
	query := h.DB.Where("is_active = ?", true).Order("sort_order ASC, id DESC")
	if c.Query("featured") == "true" {
		query = query.Where("is_featured = ?", true)
	}

	var testimonials []models.Testimonial
	if err := query.Find(&testimonials).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat testimoni", nil)
	}

	for i := range testimonials {
		testimonials[i].AvatarURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, testimonials[i].Avatar)
	}

	return dto.Success(c, testimonials)
}
