<?php

namespace App\Interfaces;

interface Calculable {
    public function calculateTotal(): float;
    public function getFormattedTotal(): string;
}