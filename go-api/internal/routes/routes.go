package routes

import (
	"it-company-api/internal/config"
	"it-company-api/internal/handlers"
	"it-company-api/internal/middleware"

	"github.com/gofiber/fiber/v2"
	"gorm.io/gorm"
)

func Register(app *fiber.App, db *gorm.DB, cfg *config.AppConfig) {
	app.Get("/health", func(c *fiber.Ctx) error {
		return c.JSON(fiber.Map{"status": "ok", "service": "go-api"})
	})

	productHandler := handlers.NewProductHandler(db, cfg)
	contentHandler := handlers.NewContentHandler(db, cfg)
	rfqHandler := handlers.NewRfqHandler(db)

	v1 := app.Group("/api/v1", middleware.GlobalRateLimit())

	v1.Get("/categories", productHandler.Categories)
	v1.Get("/products", productHandler.Index)
	v1.Get("/products/:slug", productHandler.Show)

	v1.Get("/services", contentHandler.Services)
	v1.Get("/services/:slug", contentHandler.ServiceDetail)
	v1.Get("/portfolios", contentHandler.Portfolios)
	v1.Get("/testimonials", contentHandler.Testimonials)

	v1.Post("/rfq", middleware.RfqRateLimit(), rfqHandler.Store)
}
