package models

import (
	"strings"
	"time"

	"gorm.io/datatypes"
	"gorm.io/gorm"
)

func BuildAssetURL(baseURL string, path *string) *string {
	if path == nil || *path == "" {
		return nil
	}
	if strings.HasPrefix(*path, "http://") || strings.HasPrefix(*path, "https://") {
		return path
	}
	full := strings.TrimRight(baseURL, "/") + "/" + strings.TrimLeft(*path, "/")
	return &full
}

type ProductCategory struct {
	ID          uint64    `gorm:"primaryKey;column:id" json:"id"`
	Name        string    `gorm:"column:name" json:"name"`
	Slug        string    `gorm:"column:slug" json:"slug"`
	Type        string    `gorm:"column:type" json:"type"`
	Icon        *string   `gorm:"column:icon" json:"icon"`
	Description *string   `gorm:"column:description" json:"description"`
	SortOrder   uint16    `gorm:"column:sort_order" json:"sort_order"`
	IsActive    bool      `gorm:"column:is_active" json:"is_active"`
	CreatedAt   time.Time `gorm:"column:created_at" json:"created_at"`
	UpdatedAt   time.Time `gorm:"column:updated_at" json:"updated_at"`
}

func (ProductCategory) TableName() string { return "product_categories" }

type Product struct {
	ID               uint64          `gorm:"primaryKey;column:id" json:"id"`
	CategoryID       uint64          `gorm:"column:category_id" json:"category_id"`
	Category         ProductCategory `gorm:"foreignKey:CategoryID;references:ID" json:"category,omitempty"`
	Name             string          `gorm:"column:name" json:"name"`
	Slug             string          `gorm:"column:slug" json:"slug"`
	SKU              *string         `gorm:"column:sku" json:"sku"`
	Brand            *string         `gorm:"column:brand" json:"brand"`
	ProductType      string          `gorm:"column:product_type" json:"product_type"`
	PricingModel     string          `gorm:"column:pricing_model" json:"pricing_model"`
	BillingCycle     *string         `gorm:"column:billing_cycle" json:"billing_cycle"`
	Price            float64         `gorm:"column:price" json:"price"`
	DiscountPrice    *float64        `gorm:"column:discount_price" json:"discount_price"`
	ShowPrice        bool            `gorm:"column:show_price" json:"show_price"`
	StockStatus      string          `gorm:"column:stock_status" json:"stock_status"`
	StockQty         *uint           `gorm:"column:stock_qty" json:"stock_qty"`
	ShortDescription string          `gorm:"column:short_description" json:"short_description"`
	Description      *string         `gorm:"column:description" json:"description,omitempty"`
	Specifications   datatypes.JSON  `gorm:"column:specifications" json:"specifications"`
	Features         datatypes.JSON  `gorm:"column:features" json:"features"`
	Thumbnail        *string         `gorm:"column:thumbnail" json:"thumbnail"`
	ThumbnailURL     *string         `gorm:"-" json:"thumbnail_url"`
	Gallery          datatypes.JSON  `gorm:"column:gallery" json:"gallery"`
	DemoURL          *string         `gorm:"column:demo_url" json:"demo_url"`
	BrochureURL      *string         `gorm:"column:brochure_url" json:"brochure_url"`
	MetaTitle        *string         `gorm:"column:meta_title" json:"meta_title,omitempty"`
	MetaDescription  *string         `gorm:"column:meta_description" json:"meta_description,omitempty"`
	IsFeatured       bool            `gorm:"column:is_featured" json:"is_featured"`
	IsActive         bool            `gorm:"column:is_active" json:"is_active"`
	ViewsCount       uint64          `gorm:"column:views_count" json:"views_count"`
	CreatedAt        time.Time       `gorm:"column:created_at" json:"created_at"`
	UpdatedAt        time.Time       `gorm:"column:updated_at" json:"updated_at"`
	DeletedAt        gorm.DeletedAt  `gorm:"column:deleted_at;index" json:"-"`
}

func (Product) TableName() string { return "products" }

type Service struct {
	ID               uint64         `gorm:"primaryKey;column:id" json:"id"`
	Name             string         `gorm:"column:name" json:"name"`
	Slug             string         `gorm:"column:slug" json:"slug"`
	Pillar           string         `gorm:"column:pillar" json:"pillar"`
	Icon             *string        `gorm:"column:icon" json:"icon"`
	ShortDescription string         `gorm:"column:short_description" json:"short_description"`
	Description      *string        `gorm:"column:description" json:"description"`
	Workflow         datatypes.JSON `gorm:"column:workflow" json:"workflow"`
	Deliverables     datatypes.JSON `gorm:"column:deliverables" json:"deliverables"`
	Thumbnail        *string        `gorm:"column:thumbnail" json:"thumbnail"`
	ThumbnailURL     *string        `gorm:"-" json:"thumbnail_url"`
	SortOrder        uint16         `gorm:"column:sort_order" json:"sort_order"`
	IsFeatured       bool           `gorm:"column:is_featured" json:"is_featured"`
	IsActive         bool           `gorm:"column:is_active" json:"is_active"`
	CreatedAt        time.Time      `gorm:"column:created_at" json:"created_at"`
	UpdatedAt        time.Time      `gorm:"column:updated_at" json:"updated_at"`
	DeletedAt        gorm.DeletedAt `gorm:"column:deleted_at;index" json:"-"`
}

func (Service) TableName() string { return "services" }

type Portfolio struct {
	ID           uint64         `gorm:"primaryKey;column:id" json:"id"`
	ServiceID    *uint64        `gorm:"column:service_id" json:"service_id"`
	Service      *Service       `gorm:"foreignKey:ServiceID;references:ID" json:"service,omitempty"`
	Title        string         `gorm:"column:title" json:"title"`
	Slug         string         `gorm:"column:slug" json:"slug"`
	ClientName   string         `gorm:"column:client_name" json:"client_name"`
	Industry     *string        `gorm:"column:industry" json:"industry"`
	Summary      string         `gorm:"column:summary" json:"summary"`
	Challenge    *string        `gorm:"column:challenge" json:"challenge"`
	Solution     *string        `gorm:"column:solution" json:"solution"`
	Results      datatypes.JSON `gorm:"column:results" json:"results"`
	TechStack    datatypes.JSON `gorm:"column:tech_stack" json:"tech_stack"`
	Thumbnail    *string        `gorm:"column:thumbnail" json:"thumbnail"`
	ThumbnailURL *string        `gorm:"-" json:"thumbnail_url"`
	Gallery      datatypes.JSON `gorm:"column:gallery" json:"gallery"`
	ProjectURL   *string        `gorm:"column:project_url" json:"project_url"`
	CompletedAt  *time.Time     `gorm:"column:completed_at" json:"completed_at"`
	IsFeatured   bool           `gorm:"column:is_featured" json:"is_featured"`
	IsActive     bool           `gorm:"column:is_active" json:"is_active"`
	CreatedAt    time.Time      `gorm:"column:created_at" json:"created_at"`
	UpdatedAt    time.Time      `gorm:"column:updated_at" json:"updated_at"`
	DeletedAt    gorm.DeletedAt `gorm:"column:deleted_at;index" json:"-"`
}

func (Portfolio) TableName() string { return "portfolios" }

type Testimonial struct {
	ID             uint64    `gorm:"primaryKey;column:id" json:"id"`
	PortfolioID    *uint64   `gorm:"column:portfolio_id" json:"portfolio_id"`
	ClientName     string    `gorm:"column:client_name" json:"client_name"`
	ClientPosition *string   `gorm:"column:client_position" json:"client_position"`
	CompanyName    string    `gorm:"column:company_name" json:"company_name"`
	CompanyLogo    *string   `gorm:"column:company_logo" json:"company_logo"`
	Avatar         *string   `gorm:"column:avatar" json:"avatar"`
	AvatarURL      *string   `gorm:"-" json:"avatar_url"`
	Quote          string    `gorm:"column:quote" json:"quote"`
	Rating         uint8     `gorm:"column:rating" json:"rating"`
	SortOrder      uint16    `gorm:"column:sort_order" json:"sort_order"`
	IsFeatured     bool      `gorm:"column:is_featured" json:"is_featured"`
	IsActive       bool      `gorm:"column:is_active" json:"is_active"`
	CreatedAt      time.Time `gorm:"column:created_at" json:"created_at"`
	UpdatedAt      time.Time `gorm:"column:updated_at" json:"updated_at"`
}

func (Testimonial) TableName() string { return "testimonials" }

type RfqInquiry struct {
	ID            uint64    `gorm:"primaryKey;column:id" json:"id"`
	ReferenceCode string    `gorm:"column:reference_code" json:"reference_code"`
	InquiryType   string    `gorm:"column:inquiry_type" json:"inquiry_type"`
	ProductID     *uint64   `gorm:"column:product_id" json:"product_id"`
	ServiceID     *uint64   `gorm:"column:service_id" json:"service_id"`
	AssignedTo    *uint64   `gorm:"column:assigned_to" json:"assigned_to"`
	CustomerName  string    `gorm:"column:customer_name" json:"customer_name"`
	CompanyName   *string   `gorm:"column:company_name" json:"company_name"`
	Email         string    `gorm:"column:email" json:"email"`
	PhoneWhatsApp string    `gorm:"column:phone_whatsapp" json:"phone_whatsapp"`
	Quantity      uint      `gorm:"column:quantity" json:"quantity"`
	BudgetRange   *string   `gorm:"column:budget_range" json:"budget_range"`
	Message       string    `gorm:"column:message" json:"message"`
	Status        string    `gorm:"column:status" json:"status"`
	AdminNotes    *string   `gorm:"column:admin_notes" json:"-"`
	Source        string    `gorm:"column:source" json:"source"`
	IPAddress     *string   `gorm:"column:ip_address" json:"-"`
	CreatedAt     time.Time `gorm:"column:created_at" json:"created_at"`
	UpdatedAt     time.Time `gorm:"column:updated_at" json:"updated_at"`
}

func (RfqInquiry) TableName() string { return "rfq_inquiries" }
