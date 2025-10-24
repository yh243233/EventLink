@extends('adminlte::page')

@section('title', 'FJ管理システム')

@section('content')

<div id="app"></div>

@stop

@section('css')
<link rel="stylesheet" href="{{ asset('resources/common/css/adminlte_customize.css'). '?' . time() }}">
@stop

@section('js')
@stop
