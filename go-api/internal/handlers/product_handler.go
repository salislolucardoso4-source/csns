package handlers

import (
	"errors"
	"math"
	"strconv"
	"strings"

	"it-company-api/internal/config"
	"it-company-api/internal/dto"
	"it-company-api/internal/models"

	"github.com/gofiber/fiber/v2"
	"gorm.io/gorm"
)

type ProductHandler struct {
	DB  *gorm.DB
	Cfg *config.AppConfig
}

func NewProductHandler(db *gorm.DB, cfg *config.AppConfig) *ProductHandler {
	return &ProductHandler{DB: db, Cfg: cfg}
}

func (h *ProductHandler) Index(c *fiber.Ctx) error {
	page := max(c.QueryInt("page", 1), 1)
	perPage := c.QueryInt("per_page", 12)
	if perPage < 1 || perPage > 50 {
		perPage = 12
	}

	query := h.DB.Model(&models.Product{}).
		Preload("Category").
		Where("products.is_active = ?", true)

	if q := strings.TrimSpace(c.Query("q")); q != "" {
		like := "%" + q + "%"
		query = query.Where(
			"(products.name LIKE ? OR products.sku LIKE ? OR products.brand LIKE ? OR products.short_description LIKE ?)",
			like, like, like, like,
		)
	}

	if pType := c.Query("type"); pType == "hardware" || pType == "software" {
		query = query.Where("products.product_type = ?", pType)
	}

	if catSlug := strings.TrimSpace(c.Query("category")); catSlug != "" {
		query = query.Joins("JOIN product_categories ON product_categories.id = products.category_id").
			Where("product_categories.slug = ?", catSlug)
	}

	if minStr := c.Query("min_price"); minStr != "" {
		if minVal, err := strconv.ParseFloat(minStr, 64); err == nil && minVal >= 0 {
			query = query.Where("COALESCE(products.discount_price, products.price) >= ?", minVal)
		}
	}
	if maxStr := c.Query("max_price"); maxStr != "" {
		if maxVal, err := strconv.ParseFloat(maxStr, 64); err == nil && maxVal > 0 {
			query = query.Where("COALESCE(products.discount_price, products.price) <= ?", maxVal)
		}
	}

	if c.Query("featured") == "true" || c.Query("featured") == "1" {
		query = query.Where("products.is_featured = ?", true)
	}

	var total int64
	if err := query.Count(&total).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal menghitung produk", nil)
	}

	switch c.Query("sort") {
	case "price_asc":
		query = query.Order("COALESCE(products.discount_price, products.price) ASC")
	case "price_desc":
		query = query.Order("COALESCE(products.discount_price, products.price) DESC")
	case "popular":
		query = query.Order("products.views_count DESC")
	default:
		query = query.Order("products.is_featured DESC, products.created_at DESC")
	}

	var products []models.Product
	offset := (page - 1) * perPage
	if err := query.Limit(perPage).Offset(offset).Find(&products).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat katalog produk", nil)
	}

	for i := range products {
		products[i].ThumbnailURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, products[i].Thumbnail)
	}

	return dto.Paginated(c, products, dto.Meta{
		Page:       page,
		PerPage:    perPage,
		Total:      total,
		TotalPages: int(math.Ceil(float64(total) / float64(perPage))),
	})
}

func (h *ProductHandler) Show(c *fiber.Ctx) error {
	slug := c.Params("slug")

	var product models.Product
	err := h.DB.Preload("Category").
		Where("slug = ? AND is_active = ?", slug, true).
		First(&product).Error

	if errors.Is(err, gorm.ErrRecordNotFound) {
		return dto.Error(c, fiber.StatusNotFound, "Produk tidak ditemukan", nil)
	}
	if err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat detail produk", nil)
	}

	product.ThumbnailURL = models.BuildAssetURL(h.Cfg.AssetBaseURL, product.Thumbnail)

	go func(id uint64) {
		_ = h.DB.Model(&models.Product{}).
			Where("id = ?", id).
			UpdateColumn("views_count", gorm.Expr("views_count + 1")).Error
	}(product.ID)

	return dto.Success(c, product)
}

func (h *ProductHandler) Categories(c *fiber.Ctx) error {
	query := h.DB.Where("is_active = ?", true).Order("sort_order ASC, name ASC")
	if cType := c.Query("type"); cType == "hardware" || cType == "software" {
		query = query.Where("type = ?", cType)
	}

	var categories []models.ProductCategory
	if err := query.Find(&categories).Error; err != nil {
		return dto.Error(c, fiber.StatusInternalServerError, "Gagal memuat kategori", nil)
	}

	return dto.Success(c, categories)
}
