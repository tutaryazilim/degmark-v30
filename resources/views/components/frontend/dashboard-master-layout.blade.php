@props(['title' => null])

@extends('frontend.layouts.master')

@section('meta_title', $title)
@section('meta_description', $title)

@section('contents')
    <x-frontend.breadcrumb :title="$title" />

    <section class="wsus__dashboard mt_60">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-4">
                    <x-frontend.dashboard-sidebar />
                </div>
                <div class="col-xl-9 col-md-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </section>
@endsection
