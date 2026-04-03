<?php
class HCN
{
    public $dai;
    public $rong;

    public function __construct($dai, $rong)
    {
        $this->dai = $dai;
        $this->rong = $rong;
    }

    public function tinhDienTich()
    {
        return $this->dai * $this->rong;
    }
}

$a = new HCN(5, 2);
$b = new HCN(10, 8);
$c = new HCN(15, 12);

echo "Diện tích hình chữ nhật a: " . $a->tinhDienTich() . "<br>";
echo "Diện tích hình chữ nhật b: " . $b->tinhDienTich() . "<br>";
echo "Diện tích hình chữ nhật c: " . $c->tinhDienTich() . "<br>";
