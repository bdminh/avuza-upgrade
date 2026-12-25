<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Thin adapter for the existing Avuza backend. Configure AVUZA_API_URL and
 * endpoint paths in .env. Demo data is used only when the API is not configured
 * or is unavailable, so the UI can be developed independently.
 */
class StorefrontApi
{
    private function get(string $path, array $query = []): ?array
    {
        $base = rtrim((string) config('services.avuza.url'), '/');
        if (!$base) return null;

        try {
            $response = Http::acceptJson()->timeout(8)->get($base . '/' . ltrim($path, '/'), $query);
            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    public function categories(): array
    {
        $data = $this->get(env('AVUZA_CATEGORIES_ENDPOINT', '/api/categories'));
        return $this->unwrap($data, 'data') ?: [
            ['name' => __('catalog.categories.drinks'), 'slug' => 'do-uong', 'image' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=700'],
            ['name' => __('catalog.categories.food'), 'slug' => 'thuc-pham', 'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=700'],
            ['name' => __('catalog.categories.cosmetics'), 'slug' => 'hoa-my-pham', 'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=700'],
            ['name' => __('catalog.categories.snacks'), 'slug' => 'snack-banh-keo', 'image' => 'https://images.unsplash.com/photo-1621939514649-280e2aa2f4a0?w=700'],
        ];
    }

    public function products(string $group = 'all', array $filters = []): array
    {
        $endpoint = env('AVUZA_PRODUCTS_ENDPOINT', '/api/products');
        $data = $this->get($endpoint, array_merge($filters, ['group' => $group]));
        $items = $this->unwrap($data, 'data');
        if (is_array($items) && count($items)) {
            $items = array_map([$this, 'normalize'], $items);
            if (!empty($filters['q'])) {
                $needle = mb_strtolower((string) $filters['q']);
                $items = array_values(array_filter($items, fn ($p) => collect([
                    $p['name'] ?? '', $p['ean'] ?? '', $p['sku'] ?? '', $p['brand'] ?? '', $p['description'] ?? '',
                ])->contains(fn ($value) => str_contains(mb_strtolower((string) $value), $needle))));
            }
            if (!empty($filters['brand'])) {
                $items = array_values(array_filter($items, fn ($p) => mb_strtolower((string) ($p['brand'] ?? '')) === mb_strtolower((string) $filters['brand'])));
            }
            if (!empty($filters['category'])) {
                $slugMap = [
                    'do-uong' => __('catalog.categories.drinks'),
                    'thuc-pham' => __('catalog.categories.food'),
                    'hoa-my-pham' => __('catalog.categories.cosmetics'),
                    'snack-banh-keo' => __('catalog.categories.snacks'),
                ];
                $categoryName = $slugMap[$filters['category']] ?? null;
                if ($categoryName) $items = array_values(array_filter($items, fn ($p) => $p['category'] === $categoryName));
            }
            return $items;
        }

        $demo = $this->demoProducts();
        if ($group === 'snacks') return array_slice($demo, 0, 4);
        if ($group === 'drinks') return array_slice($demo, 4, 4);
        if ($group === 'household') return array_slice($demo, 8, 4);
        if ($group === 'featured') return array_slice($demo, 0, 8);
        if (!empty($filters['q'])) {
            $needle = mb_strtolower((string) $filters['q']);
            $demo = array_values(array_filter($demo, fn ($p) => collect([
                $p['name'] ?? '',
                $p['ean'] ?? '',
                $p['sku'] ?? '',
                $p['brand'] ?? '',
                $p['description'] ?? '',
            ])->contains(fn ($value) => str_contains(mb_strtolower((string) $value), $needle))));
        }
        if (!empty($filters['category'])) {
            $slugMap = [
                'do-uong' => __('catalog.categories.drinks'),
                'thuc-pham' => __('catalog.categories.food'),
                'hoa-my-pham' => __('catalog.categories.cosmetics'),
                'snack-banh-keo' => __('catalog.categories.snacks'),
            ];
            $categoryName = $slugMap[$filters['category']] ?? null;
            if ($categoryName) $demo = array_values(array_filter($demo, fn ($p) => $p['category'] === $categoryName));
        }
        if (!empty($filters['brand'])) {
            $demo = array_values(array_filter($demo, fn ($p) => mb_strtolower((string) ($p['brand'] ?? '')) === mb_strtolower((string) $filters['brand'])));
        }
        return $demo;
    }

    public function product(string $slug): ?array
    {
        $endpoint = str_replace('{slug}', rawurlencode($slug), env('AVUZA_PRODUCT_ENDPOINT', '/api/products/{slug}'));
        $data = $this->get($endpoint);
        $item = $this->unwrap($data, 'data');
        if (is_array($item) && isset($item['name'])) return $this->normalize($item);
        foreach ($this->demoProducts() as $product) if ($product['slug'] === $slug) return $product;
        return null;
    }

    private function unwrap(?array $data, string $key): mixed
    {
        if (!$data) return null;
        return $data[$key] ?? $data;
    }

    private function normalize(array $p): array
    {
        return [
            'id' => $p['id'] ?? null,
            'name' => $p['name'] ?? $p['title'] ?? 'Sản phẩm',
            'slug' => $p['slug'] ?? (string) ($p['id'] ?? 'product'),
            'price' => $p['price'] ?? $p['selling_price'] ?? 0,
            'unit' => $p['unit'] ?? 'sản phẩm',
            'image' => $p['image'] ?? $p['image_url'] ?? 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=700',
            'category' => $p['category']['name'] ?? $p['category_name'] ?? 'Hàng tiêu dùng',
            'stock' => $p['stock'] ?? $p['quantity'] ?? null,
            'badge' => $p['badge'] ?? null,
            'description' => $p['description'] ?? '',
            'ean' => $p['ean'] ?? $p['barcode'] ?? null,
            'sku' => $p['sku'] ?? null,
            'brand' => $p['brand'] ?? $p['brand_name'] ?? null,
            'origin' => $p['origin'] ?? $p['country_of_origin'] ?? null,
            'weight' => $p['weight'] ?? $p['net_weight'] ?? null,
            'pack_size' => $p['pack_size'] ?? $p['package_size'] ?? null,
            'min_order' => $p['min_order'] ?? $p['minimum_order'] ?? null,
            'storage' => $p['storage'] ?? $p['storage_instructions'] ?? null,
            'ingredients' => $p['ingredients'] ?? null,
            'allergens' => $p['allergens'] ?? null,
            'shelf_life' => $p['shelf_life'] ?? null,
        ];
    }

    private function demoProducts(): array
    {
        $rows = [
            ['Snack Qool’s vị phô mai',49,'gói','photo-1621939514649-280e2aa2f4a0','Snack & bánh kẹo','Bán chạy'],
            ['Snack Qool’s vị pizza',49,'gói','photo-1566478989037-eec170784d0b','Snack & bánh kẹo',''],
            ['Snack Qool’s vị hành',49,'gói','photo-1599490659213-e2b9527bd087','Snack & bánh kẹo','Mới'],
            ['Snack Qool’s vị paprika',49,'gói','photo-1585238342024-78d387f4a707','Snack & bánh kẹo',''],
            ['Trà xanh đóng lon',28,'lon','photo-1556679343-c7306c1976bc','Đồ uống','Bán chạy'],
            ['Nước trái cây nhiệt đới',32,'lon','photo-1622597467836-f3285f2131b8','Đồ uống',''],
            ['Nước giải khát vị đào',30,'lon','photo- bebida','Đồ uống',''],
            ['Trà trái cây',35,'chai','photo-1544145945-f90425340c7e','Đồ uống',''],
            ['Lăn khử mùi Dove',79,'chai','photo-1608248543803-ba4f8c70ae0b','Hóa mỹ phẩm',''],
            ['Xịt khử mùi Nivea Men',80,'chai','photo-1620916566398-39f1143ab7be','Hóa mỹ phẩm',''],
            ['Sữa tắm dưỡng ẩm',95,'chai','photo-1608248543803-ba4f8c70ae0b','Hóa mỹ phẩm',''],
            ['Gel chăm sóc cá nhân',73,'tuýp','photo-1556228720-195a672e8a03','Hóa mỹ phẩm',''],
        ];
        return array_map(function ($r, $i) {
            $slug = 'avuza-product-' . ($i + 1);
            $photo = str_starts_with($r[3], 'photo-') && $r[3] !== 'photo- bebida' ? $r[3] : 'photo-1542838132-92c53300491e';
            $ean = '859' . str_pad((string) (1000000000 + $i), 10, '0', STR_PAD_LEFT);
            $packSizes = ['6 gói', '12 lon', '12 chai', '24 tuýp'];
            $origins = ['Việt Nam', 'Thái Lan', 'Đài Loan', 'Hàn Quốc'];
            $localizedName = __("catalog.products.p".($i + 1));
            $unit = match (app()->getLocale()) {
                'en' => match ($r[2]) {'lon' => 'can', 'chai' => 'bottle', 'tuýp' => 'tube', default => 'pack'},
                'cs' => match ($r[2]) {'lon' => 'plechovka', 'chai' => 'láhev', 'tuýp' => 'tuba', default => 'balení'},
                default => $r[2],
            };
            $origin = match (app()->getLocale()) {
                'en' => $origins[$i % count($origins)] === 'Việt Nam' ? 'Vietnam' : ($origins[$i % count($origins)] === 'Thái Lan' ? 'Thailand' : ($origins[$i % count($origins)] === 'Đài Loan' ? 'Taiwan' : 'Korea')),
                'cs' => $origins[$i % count($origins)] === 'Việt Nam' ? 'Vietnam' : ($origins[$i % count($origins)] === 'Thái Lan' ? 'Thajsko' : ($origins[$i % count($origins)] === 'Đài Loan' ? 'Tchaj-wan' : 'Korea')),
                default => $origins[$i % count($origins)],
            };
            return [
                'id' => $i + 1,
                'name' => __("catalog.products.p".($i + 1)) ?: $r[0],
                'slug' => $slug,
                'price' => $r[1],
                'unit' => $unit,
                'image' => 'https://images.unsplash.com/'.$photo.'?auto=format&fit=crop&w=700&q=85',
                'category' => match ($r[4]) {
                    'Đồ uống' => __('catalog.categories.drinks'),
                    'Thực phẩm' => __('catalog.categories.food'),
                    'Hóa mỹ phẩm' => __('catalog.categories.cosmetics'),
                    default => __('catalog.categories.snacks'),
                },
                'stock' => 36,
                'badge' => $r[5],
                'description' => match (app()->getLocale()) {
                    'en' => $localizedName . ' is an authentic product suitable for retail shops, minimarts, restaurants and dealers. The details below are demo data for interface illustration.',
                    'cs' => $localizedName . ' je originální produkt vhodný pro maloobchodní obchody, mini markety, restaurace a prodejce. Níže uvedené údaje jsou demo data.',
                    default => $localizedName . ' là sản phẩm chính hãng, phù hợp cho cửa hàng bán lẻ, siêu thị mini, nhà hàng và đại lý. Thông tin chi tiết dưới đây là dữ liệu mẫu để minh họa giao diện.',
                },
                'ean' => $ean,
                'sku' => 'AVU-' . strtoupper(substr(md5($slug), 0, 8)),
                'brand' => 'Avuza selection',
                'origin' => $origin,
                'weight' => $r[2] === 'lon' || $r[2] === 'chai' ? '330 ml' : '50 g',
                'pack_size' => $packSizes[$i % count($packSizes)],
                'min_order' => '1 ' . $r[2],
                'storage' => match (app()->getLocale()) {'en' => 'Store in a dry, cool place away from direct sunlight.', 'cs' => 'Skladujte na suchém a chladném místě mimo přímé sluneční světlo.', default => 'Bảo quản nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp.'},
                'ingredients' => match (app()->getLocale()) {'en' => 'Ingredients will be updated according to the actual package/batch.', 'cs' => 'Složení bude aktualizováno podle skutečné etikety/dávky.', default => 'Thông tin thành phần sẽ được cập nhật theo bao bì/lô hàng thực tế.'},
                'allergens' => match (app()->getLocale()) {'en' => 'Please check the package label for allergen information.', 'cs' => 'Informace o alergenech ověřte na etiketě balení.', default => 'Vui lòng kiểm tra nhãn bao bì để xác nhận dị ứng.'},
                'shelf_life' => match (app()->getLocale()) {'en' => 'As stated on package', 'cs' => 'Podle údaje na obalu', default => 'Theo ngày trên bao bì'},
            ];
        }, $rows, array_keys($rows));
    }
}
