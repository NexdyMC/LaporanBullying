@extends('layouts.staff', ['pageTitle' => 'Profil', 'roleLabel' => $roleLabel ?? 'Admin'])

@section('title', 'Profil ' . ($roleLabel ?? 'Staf') . ' | LaporBullying')

@section('staff_content')
  @include('partials.profil-content')
@endsection
