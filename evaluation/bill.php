<?php
$customerName = "John Doe";
$phoneNumber = "01711000000";
$tableNumber = "Table 05";

$items = [
    "Chicken Burger" => 220,
    "French Fries" => 110,
    "Cold Coffee" => 150,
    "Pasta" => 280,
    "Mineral Water" => 30
];

function total(array $items): float {
    $total = 0;
    foreach ($items as $price) {
        $total += $price;
    }
    return $total;
}

function discount(float $total): float {
    if ($total >= 500) {
        $discount = $total * 0.10;
    } elseif ($total >= 300) {
        $discount = $total * 0.05;
    } else {
        $discount = 0;
    }
    return $discount;
}

class Order {
    private string $customerName;
    private string $phoneNumber;
    private string $tableNumber;
    private array $items;

    public function __construct(string $customerName, string $phoneNumber, string $tableNumber, array $items) {
        $this->customerName = $customerName;
        $this->phoneNumber = $phoneNumber;
        $this->tableNumber = $tableNumber;
        $this->items = $items;
    }

    public function getCustomerName(): string {
        return $this->customerName;
    }

    public function getTotal(): float {
        $total = 0;
        foreach ($this->items as $price) {
            $total += $price;
        }
        return $total;
    }
}

$totalBill = total($items);
$discountAmount = discount($totalBill);
$payableAmount = $totalBill - $discountAmount;

$order = new Order($customerName, $phoneNumber, $tableNumber, $items);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Bill</title>
</head>
<body>
    <h1><?php echo "$customerName, $phoneNumber, $tableNumber"; ?></h1>
    <table border="1">
        <tr>
            <th>Item</th>
            <th>Price (Tk)</th>
        </tr>
        <?php
        foreach ($items as $item => $price) {
            echo "<tr><td>$item</td><td>$price</td></tr>";
        }
        ?>
    </table>

    <p>Total Bill: <?php echo $totalBill; ?> Tk</p>
    <p>Discount: <?php echo $discountAmount; ?> Tk</p>
    <p>Amount to Pay: <?php echo $payableAmount; ?> Tk</p>

    <p><?php echo $order->getCustomerName() . " Total (from the class): " . $order->getTotal() . " Tk"; ?></p>
</body>
</html>