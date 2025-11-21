<?php
class Calculator {
    private $num1;
    private $num2;
    public function __construct() {
        $this->num1 = 0;
        $this->num2 = 0;
    }
    public function displayMenu() {
        echo "1. Ввести два числа\n";
        echo "2. Выполнить сложение\n";
        echo "3. Выполнить вычитание\n";
        echo "4. Выполнить деление\n";
        echo "5. Возвести число в степень\n";
        echo "Выберите пункт меню: ";
    }
    public function run() {
        while (true) {
            $this->displayMenu();
            $choice = trim(fgets(STDIN));
            switch ($choice) {
                case '1':
                    $this->inputNumbers();
                    break;
                case '2':
                    break;
                    break;
                case '4':
                    break;
                case '5':
                    break;
                default:
                    echo "Неверный выбор. Попробуйте снова.\n";
            }
        }
    }
    private function inputNumbers() {
        echo "Введите первое число: ";
        $this->num1 = (float)trim(fgets(STDIN));
        echo "Введите второе число: ";
        $this->num2 = (float)trim(fgets(STDIN));
        echo "Числа сохранены: {$this->num1} и {$this->num2}\n";
    }
}
$calculator = new Calculator();
$calculator->run();
?>