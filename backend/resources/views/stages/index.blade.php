@extends('layouts.public')

@section('content')
<div class="page-content">
    <div class="container mx-auto px-4 py-8">
     <div class="text-center mb-12">
         <h1 class="section-title">Nos Stages de Danse</h1>
         <hr class="divider" />
         <p class="text-xl text-gray-600 max-w-2xl mx-auto">
             Découvrez nos stages intensifs pour progresser rapidement et vous perfectionner dans votre style de danse préféré.
         </p>
     </div>

    <livewire:stages-list />
</div>
</div>
@endsection