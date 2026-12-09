package dto

type CreateRfqRequest struct {
	InquiryType   string  `json:"inquiry_type" validate:"required,oneof=product service general"`
	ProductID     *uint64 `json:"product_id" validate:"omitempty,gt=0"`
	ServiceID     *uint64 `json:"service_id" validate:"omitempty,gt=0"`
	CustomerName  string  `json:"customer_name" validate:"required,min=2,max=120"`
	CompanyName   *string `json:"company_name" validate:"omitempty,max=150"`
	Email         string  `json:"email" validate:"required,email,max=150"`
	PhoneWhatsApp string  `json:"phone_whatsapp" validate:"required,min=8,max=30"`
	Quantity      uint    `json:"quantity" validate:"omitempty,min=1,max=10000"`
	BudgetRange   *string `json:"budget_range" validate:"omitempty,max=80"`
	Message       string  `json:"message" validate:"required,min=10,max=2000"`
	Source        string  `json:"source" validate:"omitempty,oneof=web mobile whatsapp"`
}
