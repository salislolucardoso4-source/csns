package config

import (
	"log"
	"os"

	"github.com/joho/godotenv"
)

type AppConfig struct {
	AppEnv           string
	AppPort          string
	DBDriver         string
	DBPath           string
	DBHost           string
	DBPort           string
	DBName           string
	DBUser           string
	DBPass           string
	CORSAllowOrigins string
	AssetBaseURL     string
	APISharedSecret  string
}

func Load() *AppConfig {
	if err := godotenv.Load(); err != nil {
		log.Println("[config] .env tidak ditemukan, menggunakan environment OS")
	}

	return &AppConfig{
		AppEnv:           getEnv("APP_ENV", "local"),
		AppPort:          getEnv("APP_PORT", "8080"),
		DBDriver:         getEnv("DB_DRIVER", "mysql"),
		DBPath:           getEnv("DB_PATH", "../laravel-web/database/database.sqlite"),
		DBHost:           getEnv("DB_HOST", "127.0.0.1"),
		DBPort:           getEnv("DB_PORT", "3306"),
		DBName:           getEnv("DB_DATABASE", "it_company_db"),
		DBUser:           getEnv("DB_USERNAME", "root"),
		DBPass:           getEnv("DB_PASSWORD", ""),
		CORSAllowOrigins: getEnv("CORS_ALLOW_ORIGINS", "http://127.0.0.1:8000,http://localhost:8000"),
		AssetBaseURL:     getEnv("ASSET_BASE_URL", "http://127.0.0.1:8000/storage"),
		APISharedSecret:  getEnv("API_SHARED_SECRET", ""),
	}
}

func getEnv(key, fallback string) string {
	if val := os.Getenv(key); val != "" {
		return val
	}
	return fallback
}
