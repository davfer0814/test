<div {{ $attributes->merge(['class' => 'alert ' . $class]) }} role="alert">
  Usted ha ingresado como: {{ $nom }}
  <p>{{ $slot }}</p>
</div>