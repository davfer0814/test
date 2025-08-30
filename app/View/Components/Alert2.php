<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert2 extends Component
{
    public $class;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($type = 'alert-primary')
    {
        switch ($type) {
            case 'primary':
                $class = 'alert-primary';
                break;
            case 'secondary':
                $class = 'alert-secondary';
                break; 
            case 'danger':
                $class = 'alert-danger';
                break;
            case 'warning':
                $class = 'alert-warning';
                break;  
            case 'info':
                $class = 'alert-info';
                break;   
            case 'light':
                $class = 'alert-light';
                break;   
            case 'dark':
                $class = 'alert-dark';
                break;                                                           
            default:
                $class = 'alert-primary';
                break;
        }
        $this->class = $class;        
    }
    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.alert2');
    }
}
