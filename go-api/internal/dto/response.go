package dto

import "github.com/gofiber/fiber/v2"

type Meta struct {
	Page       int   `json:"page"`
	PerPage    int   `json:"per_page"`
	Total      int64 `json:"total"`
	TotalPages int   `json:"total_pages"`
}

func Success(c *fiber.Ctx, data any) error {
	return c.Status(fiber.StatusOK).JSON(fiber.Map{
		"success": true,
		"data":    data,
	})
}

func Paginated(c *fiber.Ctx, data any, meta Meta) error {
	return c.Status(fiber.StatusOK).JSON(fiber.Map{
		"success": true,
		"data":    data,
		"meta":    meta,
	})
}

func Error(c *fiber.Ctx, status int, message string, details any) error {
	res := fiber.Map{
		"success": false,
		"message": message,
	}
	if details != nil {
		res["errors"] = details
	}
	return c.Status(status).JSON(res)
}
