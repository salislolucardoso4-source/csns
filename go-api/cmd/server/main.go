package main

import (
	"log"
	"os"
	"os/signal"
	"syscall"
	"time"

	"it-company-api/internal/config"
	"it-company-api/internal/middleware"
	"it-company-api/internal/routes"

	"github.com/gofiber/fiber/v2"
	"github.com/gofiber/fiber/v2/middleware/compress"
	"github.com/gofiber/fiber/v2/middleware/helmet"
	"github.com/gofiber/fiber/v2/middleware/logger"
	"github.com/gofiber/fiber/v2/middleware/recover"
)

func main() {
	cfg := config.Load()
	db := config.ConnectDB(cfg)

	app := fiber.New(fiber.Config{
		AppName:      "IT Company High-Performance API v1",
		ReadTimeout:  10 * time.Second,
		WriteTimeout: 10 * time.Second,
		IdleTimeout:  30 * time.Second,
	})

	app.Use(recover.New())
	app.Use(helmet.New())
	app.Use(compress.New())
	app.Use(logger.New())
	app.Use(middleware.CORS(cfg))

	routes.Register(app, db, cfg)

	go func() {
		addr := ":" + cfg.AppPort
		log.Printf("[server] Go Fiber API berjalan di http://localhost%s", addr)
		if err := app.Listen(addr); err != nil {
			log.Fatalf("[server] gagal menjalankan server: %v", err)
		}
	}()

	quit := make(chan os.Signal, 1)
	signal.Notify(quit, os.Interrupt, syscall.SIGTERM)
	<-quit

	log.Println("[server] mematikan server dengan aman...")
	_ = app.ShutdownWithTimeout(5 * time.Second)
}
