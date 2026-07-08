<?php
class BankAccount {
    public $accountNumber;
    public $accountName;
    public $balance;

    public function __construct($number, $name, $balance) {
        $this->accountNumber = $number;
        $this->accountName = $name;
        $this->balance = $balance;
    }

    public function deposit($amount) {
        $this->balance += $amount;
    }

    public function withdraw($amount) {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Số dư không đủ để rút!<br>";
        }
    }

    public function showBalance() {
        echo "Tài khoản: {$this->accountNumber} - Chủ thẻ: {$this->accountName} - Số dư: {$this->balance} VND<br>";
    }
}

// Chạy thử
$acc = new BankAccount("012353035XX", "Pham Gia Khanh", 500000);
$acc->deposit(200000);
$acc->withdraw(100000);
$acc->showBalance();
$acc->withdraw(100); // Thử rút lố tiền
$acc->showBalance();
?>