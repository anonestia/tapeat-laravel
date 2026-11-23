<?php

class Item {
    public string $key;
    public string $title;
    public string $stand;
    public int $priceNum;
    public int $stock;
    public string $category;
    public string $img;
    public bool $isAvailable;

    public function __construct(
        string $key, 
        string $title, 
        string $stand, 
        int $priceNum, 
        int $stock, 
        string $category, 
        string $img, 
        bool $isAvailable = true
    ) {
        $this->key = $key;
        $this->title = $title;
        $this->stand = $stand;
        $this->priceNum = $priceNum;
        $this->stock = $stock;
        $this->category = $category;
        $this->img = $img;
        $this->isAvailable = $isAvailable;
    }

    // Returns array of Item objects
    public static function getAllItems(): array {
        return [
            new Item("nasi-goreng", "Nasi Goreng Ayam", "Kantin Ibu Siti - Stand 01", 12000, 15, "makanan-berat", "src/Assets/images/nasiGoreng.jpg"),
            new Item("mie-ayam", "Mie Ayam Spesial", "Kantin Mie Sedap - Stand 02", 10000, 0, "makanan-berat", "src/Assets/images/nasiKuning.jpg", false),
            new Item("ayam-geprek", "Ayam Geprek Sambal Matah", "Kantin Mbak Rini - Stand 03", 15000, 20, "makanan-berat", "src/Assets/images/nasiAyamKatsu.jpg"),
            new Item("jus-buah", "Jus Alpukat / Mangga", "Depot Juice Segar - Stand 07", 8000, 30, "minuman", "src/Assets/images/EstehManis.jpg"),
            new Item("es-teh", "Es Teh Manis", "Kantin Berkah - Stand 05", 3000, 50, "minuman", "src/Assets/images/EstehManis.jpg")
        ];
    }

    // Business Logic: Filters items by search keyword and category
    public static function getFilteredItems(string $search = '', string $category = ''): array {
        $allItems = self::getAllItems();
        $filtered = [];

        foreach ($allItems as $item) {
            $matchesSearch = empty($search) || strpos(strtolower($item->title), strtolower(trim($search))) !== false;
            $matchesCategory = empty($category) || $item->category === $category;

            if ($matchesSearch && $matchesCategory) {
                $filtered[] = $item;
            }
        }

        return $filtered;
    }

    // Business Helper: Formats price to Rupiah
    public function getFormattedPrice(): string {
        return "Rp " . number_format($this->priceNum, 0, ',', '.');
    }

    // Business Helper: Generates stock badge HTML
    public function getStockBadge(): string {
        if (!$this->isAvailable || $this->stock <= 0) {
            return '<span class="stock" style="background:#fee2e2; color:#dc2626;">Stok Habis</span>';
        }
        if ($this->stock < 5) {
            return '<span class="stock" style="background:#fef3c7; color:#d97706;">Stok Menipis (' . $this->stock . ')</span>';
        }
        return '<span class="stock">Stok: ' . $this->stock . '</span>';
    }
}