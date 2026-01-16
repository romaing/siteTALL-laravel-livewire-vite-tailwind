@extends('layouts.admin')

@section('page-title', 'Bibliothèque de Médias')

@section('content')
<!-- Redirect to new media management -->
<script>
    window.location.href = '{{ route("admin.media") }}';
</script>
@endsection