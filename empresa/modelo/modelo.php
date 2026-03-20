<?php
class PricingModel {
    public function getPlans() {
        return [
            ['name' => 'CANELA', 'price' => '70', 'features' => ['TOPPINGS:', 'NUTELLA', 'NUEZ', 'GALLETA LOTUS', 'FRESA NATURAL','CAJETA','GALLETA OREO']],
            ['name' => 'ELOTE', 'price' => '75', 'features' => ['TOPPINGS:', 'NUTELLA', 'NUEZ', 'GALLETA LOTUS', 'FRESA NATURAL','CAJETA','GALLETA OREO']],
            ['name' => 'ZANAHORIA', 'price' => '75', 'features' => ['TOPPINGS:', 'NUTELLA', 'NUEZ', 'GALLETA LOTUS', 'FRESA NATURAL','CAJETA','GALLETA OREO']]
        ];
    }
}