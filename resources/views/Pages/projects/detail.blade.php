@extends('layouts.master')

@section('title', 'Detail Projects - Nuansa Decoration')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto bg-base-300 rounded-lg shadow-lg p-6">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                {{-- Image Carousel (Left) --}}
                @if ($project->images && count($project->images) > 0)
                    <div class="carousel w-full rounded-md">
                        @foreach ($project->images as $idx => $image)
                            <div id="project-img-{{ $idx }}" class="carousel-item relative w-full">
                                <div
                                    class="aspect-w-4 aspect-h-3 w-full max-h-[400px] bg-base-200 rounded-lg overflow-hidden flex items-center justify-center">
                                    <img src="{{ Storage::url($image->image_path) }}" class="w-full h-full object-cover"
                                        alt="Project Image" />
                                </div>
                                <div
                                    class="absolute left-5 right-5 top-1/2 flex -translate-y-1/2 transform justify-between">
                                    <a href="#project-img-{{ $idx === 0 ? count($project->images) - 1 : $idx - 1 }}"
                                        class="btn btn-circle">❮</a>
                                    <a href="#project-img-{{ $idx === count($project->images) - 1 ? 0 : $idx + 1 }}"
                                        class="btn btn-circle">❯</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Text Content (Right) --}}
                <div class="w-full md:w-1/2">
                    <h1 class="text-3xl font-bold mb-4">{{ $project->nama_project }}</h1>
                    <div class="mb-4 text-gray-500">
                        <span>{{ $project->tanggal_acara->format('d M Y') }}</span>
                        <span class="mx-2">·</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $project->tipe_acara)) }}</span>
                    </div>
                    <div class="mb-4">
                        <p>{{ $project->deskripsi }}</p>
                    </div>
                    <a href="{{ route('pages.projects') }}" class="btn btn-outline mt-4">Kembali ke Daftar Project</a>
                </div>
            </div>
        </div>

        {{-- Next/Previous Buttons Outside Card --}}
        <div class="flex justify-between max-w-4xl mx-auto mt-6 gap-2">
            @if ($previousProject)
                <a href="{{ route('pages.projects.detail', ['project' => $previousProject->id]) }}"
                    class="btn btn-circle btn-primary" title="Previous Project">
                    &larr;
                </a>
            @else
                <div></div>
            @endif

            @if ($nextProject)
                <a href="{{ route('pages.projects.detail', ['project' => $nextProject->id]) }}"
                    class="btn btn-circle btn-primary" title="Next Project">
                    &rarr;
                </a>
            @else
                <div></div>
            @endif
        </div>
    </div>
@endsection
