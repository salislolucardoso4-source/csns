package config

import (
	"fmt"
	"log"
	"time"

	"github.com/glebarez/sqlite"
	"gorm.io/driver/mysql"
	"gorm.io/gorm"
	"gorm.io/gorm/logger"
)

func ConnectDB(cfg *AppConfig) *gorm.DB {
	logLevel := logger.Warn
	if cfg.AppEnv == "local" {
		logLevel = logger.Info
	}

	gormCfg := &gorm.Config{
		Logger:                 logger.Default.LogMode(logLevel),
		SkipDefaultTransaction: true,
		PrepareStmt:            true,
	}

	var dialector gorm.Dialector
	if cfg.DBDriver == "sqlite" {
		dialector = sqlite.Open(cfg.DBPath)
		log.Printf("[db] menggunakan Shared SQLite: %s", cfg.DBPath)
	} else {
		dsn := fmt.Sprintf(
			"%s:%s@tcp(%s:%s)/%s?charset=utf8mb4&parseTime=True&loc=Local",
			cfg.DBUser, cfg.DBPass, cfg.DBHost, cfg.DBPort, cfg.DBName,
		)
		dialector = mysql.Open(dsn)
	}

	db, err := gorm.Open(dialector, gormCfg)
	if err != nil {
		log.Fatalf("[db] gagal konek ke database (%s): %v", cfg.DBDriver, err)
	}

	sqlDB, err := db.DB()
	if err != nil {
		log.Fatalf("[db] gagal mengambil sql.DB: %v", err)
	}

	if cfg.DBDriver == "sqlite" {
		sqlDB.SetMaxOpenConns(1)
	} else {
		sqlDB.SetMaxIdleConns(10)
		sqlDB.SetMaxOpenConns(50)
		sqlDB.SetConnMaxLifetime(30 * time.Minute)
	}

	log.Printf("[db] terkoneksi ke Shared Database (%s)", cfg.DBDriver)
	return db
}
