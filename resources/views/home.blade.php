@extends('layout.master')

@section('content')
    <div class="col-12 col-md-10">
        <div class="card">
            <div class="card-body text-center">
                <h2 class="mb-4">Authentication || webprog.io</h2>
                <p>
                    Lorem ipsum, dolor sit amet consectetur
                    adipisicing elit. Labore accusamus perferendis
                    commodi, mollitia magnam, nostrum est culpa
                    alias accusantium numquam, eius cumque quam
                    vero? Praesentium magnam sunt quasi eos
                    distinctio?
                </p>
                {{-- @can('create', '$post') --}}
                {{-- @can('create', 'App\\Models\Post')
                    <h2>Create Post</h2>
                @endcan --}}

                {{-- @can('create-post')
                    <h2>Create Post</h2>
                @endcan --}}


                {{-- @if (auth()->user()->can('create-post'))
                    <h2>Create Post</h2>
                @endif --}}

                {{-- @if (auth()->user()->can('create', '$post')) --}}
                @if (auth()->user()->can('create', 'App\\Models\Post'))
                    <h2>Create Post</h2>
                @endif
            </div>
        </div>
    </div>
@endsection
