<?php

namespace Database\Seeders;

use App\Models\AdCategoryField;
use Illuminate\Database\Seeder;

class AdCategoryFieldSeeder extends Seeder
{
    public function run(): void
    {
        // Purana data clean karke fresh insert
        AdCategoryField::truncate();

        // Helper: ek field ki row banata ha
        $f = fn (string $cat, ?string $sub, string $label, string $name, string $type, ?array $options = null, ?string $placeholder = null, bool $required = false, int $sort = 0) => [
            'category_name' => $cat,
            'sub_type'      => $sub,
            'field_label'   => $label,
            'field_name'    => $name,
            'field_type'    => $type,
            'options'       => $options,
            'placeholder'   => $placeholder,
            'is_required'   => $required,
            'sort_order'    => $sort,
        ];

        $fields = [

            // ================= REAL ESTATE (COMMON) =================
            $f('Real Estate', null, 'Purpose', 'purpose', 'select', ['For Sale', 'For Rent'], null, true, 1),
            $f('Real Estate', null, 'Society / Block', 'society_block', 'text', null, 'e.g., Phase 8, Gulshan Block 13D', false, 2),

            // ================= REAL ESTATE -> HOUSE =================
            $f('Real Estate', 'House', 'House Land Area', 'house_area', 'text', null, 'e.g., 5 Marla / 120 Sq Yd / 1 Kanal', false, 3),
            $f('Real Estate', 'House', 'Bedrooms & Bathrooms', 'rooms_info', 'text', null, 'e.g., 3 Beds, 3 Baths', false, 4),
            $f('Real Estate', 'House', 'Floors / Condition', 'house_condition', 'text', null, 'e.g., Double Storey, Brand New', false, 5),

            // ================= REAL ESTATE -> PLOT =================
            $f('Real Estate', 'Plot', 'Plot Size', 'plot_size', 'text', null, 'e.g., 120 Sq Yd / 10 Marla', false, 3),
            $f('Real Estate', 'Plot', 'Plot Category', 'plot_category', 'select', ['Residential Plot', 'Commercial Plot', 'Industrial Plot'], null, false, 4),
            $f('Real Estate', 'Plot', 'Plot Location Feature', 'plot_feature', 'select', ['Standard', 'Corner', 'Park Facing', 'Main Boulevard'], null, false, 5),
            $f('Real Estate', 'Plot', 'Possession / Status', 'plot_status', 'select', ['Possession Available', 'File / Installments', 'Approved / Ready'], null, false, 6),

            // ================= REAL ESTATE -> SHOP =================
            $f('Real Estate', 'Shop', 'Shop Area', 'shop_area', 'text', null, 'e.g., 250 Sq Ft', false, 3),
            $f('Real Estate', 'Shop', 'Floor Level', 'shop_floor', 'select', ['Ground Floor', 'Basement', 'Mezzanine', '1st Floor'], null, false, 4),
            $f('Real Estate', 'Shop', 'Frontage', 'shop_front', 'text', null, 'e.g., 15 ft Front', false, 5),
            $f('Real Estate', 'Shop', 'Advance / Deposit', 'shop_advance', 'text', null, 'e.g., 2 Months Advance', false, 6),

            // ================= REAL ESTATE -> FLAT =================
            $f('Real Estate', 'Flat', 'Covered Area', 'flat_area', 'text', null, 'e.g., 1150 Sq Ft', false, 3),
            $f('Real Estate', 'Flat', 'Bedrooms & Floor', 'flat_rooms_floor', 'text', null, 'e.g., 2 Beds, 4th Floor', false, 4),
            $f('Real Estate', 'Flat', 'Lift & Parking', 'flat_amenities', 'select', ['Lift + Parking', 'Parking Only', 'Lift Only', 'None'], null, false, 5),

            // ================= ELECTRONIC =================
            $f('Electronic', null, 'Brand / Model', 'brand', 'text', null, 'e.g., Samsung S24 / Dell', false, 1),
            $f('Electronic', null, 'Condition', 'condition', 'select', ['New', 'Used', 'Open Box'], null, false, 2),
            $f('Electronic', null, 'Warranty', 'warranty', 'select', ['No Warranty', '3 Months Checking', '6 Months', '1 Year Official'], null, false, 3),
            $f('Electronic', null, 'Available Units (Qty)', 'quantity', 'number', null, 'e.g., 3', false, 4),

            // ================= PERFUMES =================
            $f('Perfumes', null, 'Brand / House', 'brand', 'text', null, 'e.g., J., Rasasi, Dior', false, 1),
            $f('Perfumes', null, 'Type / Concentration', 'perfume_type', 'select', ['Eau De Parfum (EDP)', 'Eau De Toilette (EDT)', 'Attar / Oud Oil', 'Body Mist'], null, false, 2),
            $f('Perfumes', null, 'For', 'gender', 'select', ['Unisex', 'Men', 'Women'], null, false, 3),
            $f('Perfumes', null, 'Fragrance Family', 'fragrance_notes', 'select', ['Woody & Oud', 'Fresh & Citrus', 'Floral & Sweet', 'Spicy & Oriental', 'Musk & Amber'], null, false, 4),
            // Har volume ki apni Qty + Price
            $f('Perfumes', null, 'Bottle Volume, Quantity & Price', 'volume_variants', 'checkbox_qty_price', ['12ml', '30ml', '50ml', '100ml', '200ml'], null, false, 5),

            // ================= CLOTHS =================
            $f('Cloths', null, 'Category / Gender', 'cloth_for', 'select', ['Men', 'Women', 'Kids', 'Unisex'], null, false, 1),
            $f('Cloths', null, 'Stitching & Suit Type', 'stitch_type', 'select', ['Stitched - 1 Piece', 'Stitched - 2 Piece', 'Stitched - 3 Piece', 'Unstitched - 1 Piece', 'Unstitched - 2 Piece', 'Unstitched - 3 Piece'], null, false, 2),
            $f('Cloths', null, 'Fabric', 'fabric', 'select', ['Cotton', 'Lawn', 'Wash & Wear', 'Silk', 'Linen', 'Khaddar', 'Chiffon'], null, false, 3),
            $f('Cloths', null, 'Season / Brand', 'season_brand', 'text', null, 'e.g., Summer / Khaadi / J.', false, 4),
            // NOTE: Ye colors list form me alag se nahi dikhti. Ye har Size ke andar color options ka source hai.
            $f('Cloths', null, 'Available Colors', 'colors', 'checkbox', ['Black', 'White', 'Navy Blue', 'Grey', 'Maroon', 'Red', 'Green', 'Beige', 'Pink', 'Brown'], null, false, 5),
            // Har Size -> uske Colors -> har color ki apni Qty + Price
            $f('Cloths', null, 'Size, Colors, Quantity & Price', 'size_variants', 'checkbox_qty_price', ['Small (S)', 'Medium (M)', 'Large (L)', 'Extra Large (XL)', 'Free Size'], null, false, 6),
        ];

        foreach ($fields as $field) {
            AdCategoryField::create(array_merge($field, ['is_active' => true]));
        }
    }
}