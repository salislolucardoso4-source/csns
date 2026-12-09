package middleware

import (
	"crypto/subtle"
	"time"

	"it-company-api/internal/config"
	"it-company-api/internal/dto"

	"github.com/gofiber/fiber/v2"
	"github.com/gofiber/fiber/v2/middleware/cors"
	"github.com/gofiber/fiber/v2/middleware/limiter"
)

func CORS(cfg *config.AppConfig) fiber.Handler {
	return cors.New(cors.Config{
		AllowOrigins: cfg.CORSAllowOrigins,
		AllowMethods: "GET,POST,OPTIONS",
		AllowHeaders: "Origin,Content-Type,Accept,Authorization,X-API-Key",
		MaxAge:       3600,
	})
}

func GlobalRateLimit() fiber.Handler {
	return limiter.New(limiter.Config{
		Max:        120,
		Expiration: 1 * time.Minute,
		KeyGenerator: func(c *fiber.Ctx) string {
			return c.IP()
		},
		LimitReached: func(c *fiber.Ctx) error {
			return dto.Error(c, fiber.StatusTooManyRequests, "Terlalu banyak permintaan. Silakan coba lagi sebentar.", nil)
		},
	})
}

func RfqRateLimit() fiber.Handler {
	return limiter.New(limiter.Config{
		Max:        5,
		Expiration: 10 * time.Minute,
		KeyGenerator: func(c *fiber.Ctx) string {
			return "rfq:" + c.IP()
		},
		LimitReached: func(c *fiber.Ctx) error {
			return dto.Error(c, fiber.StatusTooManyRequests, "Batas pengiriman RFQ tercapai. Silakan tunggu beberapa menit atau hubungi via WhatsApp.", nil)
		},
	})
}

func RequireAPIKey(cfg *config.AppConfig) fiber.Handler {
	return func(c *fiber.Ctx) error {
		if cfg.APISharedSecret == "" {
			return c.Next()
		}
		key := c.Get("X-API-Key")
		if subtle.ConstantTimeCompare([]byte(key), []byte(cfg.APISharedSecret)) != 1 {
			return dto.Error(c, fiber.StatusUnauthorized, "API key tidak valid", nil)
		}
		return c.Next()
	}
}
