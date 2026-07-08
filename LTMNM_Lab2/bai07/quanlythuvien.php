<?php
class Book {
    public $title;
    public $author;
    public $price;

    public function __construct($title, $author, $price) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }
}

interface Downloadable {
    public function download();
}

class Ebook extends Book implements Downloadable {
    public $fileSize;

    public function __construct($title, $author, $price, $fileSize) {
        parent::__construct($title, $author, $price);
        $this->fileSize = $fileSize;
    }

    public function download() {
        echo "Đang tải Ebook: '{$this->title}' - Kích thước: {$this->fileSize} MB...<br>";
    }
}

// Chạy thử
$myEbook = new Ebook("Lập trình PHP", "HUIT", 150000, 15);
$myEbook->download();
?>