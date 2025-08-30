@props(['type' => 'alert-primary'])

@php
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
@endphp

<div {{ $attributes->merge(['class' => 'alert ' . $class]) }} role="alert">
  Usted ha ingresado como: {{ $nom }}
  <p>{{ $slot }}</p>
</div>