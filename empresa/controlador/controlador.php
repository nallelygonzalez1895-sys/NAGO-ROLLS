<?php
require_once 'modelo/modelo.php';

class PageController {
    public function index() {
        $model = new PricingModel();
        $plans = $model->getPlans();
        
        // Cargamos la vista y le pasamos los datos
        include 'vista/home.php';
    }
}