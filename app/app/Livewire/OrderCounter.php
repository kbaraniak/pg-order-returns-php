<?php

namespace App\Livewire;

use Livewire\Component;

class OrderCounter extends Component
{
    public $count = 0;
    public $orders = [];

    public function increment()
    {
        $this->count++;
        $this->addOrder('Added new order #' . $this->count);
    }

    public function decrement()
    {
        if ($this->count > 0) {
            $this->count--;
            $this->orders = array_slice($this->orders, 0, -1);
        }
    }

    public function resetOrders()
    {
        $this->count = 0;
        $this->orders = [];
    }

    private function addOrder($message)
    {
        $this->orders[] = [
            'id' => $this->count,
            'message' => $message,
            'timestamp' => now()->format('H:i:s'),
        ];
    }

    public function render()
    {
        return view('livewire.order-counter')->layout('layouts.app');
    }
}
