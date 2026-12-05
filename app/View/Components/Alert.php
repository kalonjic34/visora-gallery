<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $dismissible;

    protected $types=[
        'success',
        'danger',
        'warming',
        'info',
    ];

    protected $classes = ['alert'];

    /**
     * Create a new component instance.
     */
    public function __construct( $type='info',$dismissible=false)
    {
        $this->type=$this->valid_type($type);
        
        $this->classes[]="alert-{$this->type}";
        if ($dismissible) {
            $this->classes[]= "alert-dismissable fade show";
        }
        $this->dismissible=$dismissible;
    }

    protected function valid_type($type){
       return in_array($type, $this->types)?$type:'info';
    }

    function link($text, $target="#"){
        return new HtmlString("<a href=\"{$target}\"alert-link\">{$text}</a>");
    }
    function icon($url=null){
        $this->classes[]='d-flex align-items-center';
        $icon =$url??asset("icons/icon-{$this->type}.svg");
        return new HtmlString("<img class='me-2' src='{$icon}'/>");
    }
    function get_classes(){
        return join(" ",$this->classes);
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
