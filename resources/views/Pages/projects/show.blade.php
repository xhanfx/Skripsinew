@extends('layouts.master')

@section('title', 'Projects - Nuansa Decoration')


@section('content')
    {{-- Hero Section --}}
    <div class="bg-base-300 py-8 md:py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center mb-12">
                <h1 class="text-3xl lg:text-5xl font-bold mb-4">Projects</h1>
                <p class="max-w-2xl text-lg">Hasil karya dekorasi kami untuk berbagai acara</p>
            </div>
        </div>
    </div>

    <div class="gap-8 py-16 md:py-8 px-4">
        {{-- Tab Filter --}}
        @php
            $types = [
                'Semua' => 'Semua',
                'Wedding' => 'Wedding',
                'Seminar' => 'Seminar',
                'Pesta' => 'Pesta',
                'fashion_show' => 'Fashion show',
                'Formal' => 'Formal',
                'Exhibition' => 'Exhibition',
                'Lainnya' => 'Lainnya',
            ];
            $activeType = request('type', 'Semua');
        @endphp
        <div class="flex flex-wrap justify-center gap-4 mb-8">
            @foreach ($types as $typeValue => $typeLabel)
                <a href="{{ route('pages.projects', ['type' => $typeValue !== 'Semua' ? $typeValue : null]) }}"
                    class="btn btn-sm {{ $activeType === $typeValue ? 'btn-primary' : 'btn-ghost' }}">
                    {{ $typeLabel }}
                </a>
            @endforeach
        </div>
        <div class="container mx-auto">
            {{-- Masonry Grid --}}
            <div id="masonry-container" class="columns-1 sm:columns-2 lg:columns-3 gap-4 space-y-4 w-full">
                @forelse ($projects as $project)
                    <div class="break-inside-avoid bg-base-300 rounded-lg overflow-hidden shadow-lg mb-4 group">
                        <div class="relative">
                            @if ($project->images && count($project->images) > 0)
                                <img src="{{ Storage::url($project->images[0]->image_path) }}"
                                    alt="{{ $project->nama_project }}" class="w-full h-auto" />
                            @endif
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-opacity duration-300">
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-bold">{{ $project->nama_project }}</h3>
                            <p class="mt-2">{{ $project->deskripsi }}</p>
                            <div class="flex justify-between items-center mt-3">
                                <span class="badge badge-primary">{{ $project->tipe_acara }}</span>
                                <a href="{{ route('pages.projects.detail', $project->id) }}" class="btn btn-sm btn-outline">
                                    Pelajari lebih
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="flex justify-center items-center w-full h-32">
                        <span class="text-center text-md">Belum ada project.</span>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="text-center mt-12 mb-16">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
@endsection
