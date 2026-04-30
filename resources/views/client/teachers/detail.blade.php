@extends('layouts.app')
@section('title', $teacher->profile->meta_title ?? "Hồ sơ Giáo viên | {{ $teacher->name }} - One2Eng")
@section('meta_desc', $teacher->profile->meta_desc ?? "Hồ sơ Giáo viên | {{ $teacher->name }} - One2Eng")


@section('styles')
    <link href="https://vjs.zencdn.net/8.23.4/video-js.css" rel="stylesheet" />

@endsection
@section('content')

    <nav class="pt-4 pb-4 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-blue-600">{{ __('client.menu.home') }}</a> /
            <a href="{{ route('teachers') }}" class="hover:text-blue-600">{{ __('client.menu.teachers') }}</a> /
            <span class="text-gray-900 font-medium">{{ $teacher->name }}</span>
        </div>
    </nav>

    <section class="bg-white border-b py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                <div class="relative">
                    <img src="{{ $teacher->avatar_url }}"
                        class="w-40 h-40 md:w-48 md:h-48 rounded-2xl object-cover shadow-xl border-4 border-white">
                    <div
                        class="absolute bottom-3 right-3 bg-white/90 backdrop-blur px-2 py-1 rounded-lg text-xs font-bold shadow-sm flex items-center gap-1">
                        <img src="https://flagcdn.com/w20/{{ Str::lower($teacher->profile->country) }}.png"
                            class="w-5 rounded-sm"> {{ $teacher->profile->country }}
                    </div>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center gap-3 mb-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $teacher->name }}</h1>

                    </div>
                    <p class="text-lg text-gray-600 mb-6 font-medium">{{ $teacher->profile->desc }}</p>

                    @php
                        $studentCount = $teacher->students_count ?? 0;
                        $formattedStudentCount = $studentCount >= 1000 
                            ? number_format($studentCount / 1000, 1) . 'k+' 
                            : $studentCount;
                            
                        $avgRating = $teacher->reviews_avg_rating;
                        $formattedRating = $avgRating > 0 
                            ? number_format($avgRating, 1) . ' ★' 
                            : 'Chưa có đánh giá';
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <span
                                class="block text-gray-400 text-xs uppercase font-bold tracking-wider">{{ __('client.teacher_profile.experience') }}</span>
                            <span class="text-xl font-bold text-gray-900">{{ $teacher->profile->experience_years }}
                                {{ __('client.teacher_profile.years') }}</span>
                        </div>
                        <div>
                            <span
                                class="block text-gray-400 text-xs uppercase font-bold tracking-wider">{{ __('client.teacher_profile.students') }}</span>
                            <span class="text-xl font-bold text-gray-900">{{ $formattedStudentCount }}</span>
                        </div>
                        <div>
                            <span
                                class="block text-gray-400 text-xs uppercase font-bold tracking-wider">{{ __('client.teacher_profile.rating') }}</span>
                            <span class="text-xl font-bold text-gray-900 {{ $avgRating > 0 ? '' : 'text-sm text-gray-500' }}">{{ $formattedRating }}</span>
                        </div>
                        <div>
                            <span
                                class="block text-gray-400 text-xs uppercase font-bold tracking-wider">{{ __('client.teacher_profile.nationality') }}</span>
                            <span class="text-xl font-bold text-gray-900">{{ $teacher->getCountry() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <div class="lg:w-2/3 space-y-12">
                <section>
                    <h2 class="text-2xl font-bold mb-6">{{ __('client.teacher_profile.video_intro') }}</h2>
                    <div class="aspect-video bg-black rounded-3xl overflow-hidden shadow-2xl">
                        <x-video-player :source="$teacher->profile->video_url" />
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-6">{{ __('client.teacher_profile.about_me') }}</h2>
                    <div class="text-gray-600 leading-relaxed space-y-4">
                        {{ $teacher->profile->bio }}
                    </div>
                </section>

                <section>
                    <h2 class="text-2xl font-bold mb-6">{{ __('client.teacher_profile.expertise') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($teacher->profile->job_titles as $jobtitles)
                            <div class="flex items-center gap-4 p-4 bg-white border rounded-2xl">
                                <div
                                    class="w-12 h-12 bg-blue-100 flex items-center justify-center rounded-xl text-blue-600 font-bold text-xl">
                                    {{ Str::upper($jobtitles[0]) }}</div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $jobtitles }}</h4>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                @if($teacher->reviews->isNotEmpty())
                <section>
                    <h2 class="text-2xl font-bold mb-6">{{ __('client.teacher_profile.reviews') }}</h2>
                    <div class="space-y-6">
                        @foreach ($teacher->reviews as $review)
                            <div class="bg-white p-6 rounded-2xl border">
                                <div class="flex items-center gap-4 mb-4">
                                    <img src="{{ $review->student->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($review->student->name ?? 'User').'&background=random' }}"
                                        class="w-12 h-12 rounded-full shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">{{ $review->student->name ?? 'Học viên' }}</h4>
                                        <span class="text-yellow-400 text-xs">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                        </span>
                                    </div>
                                    <span class="ml-auto text-xs text-gray-400 italic">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-600 text-sm">"{{ $review->content }}"</p>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif


            </div>

            <div class="lg:w-1/3">
                <div class="bg-white p-8 rounded-3xl border shadow-sm sticky top-28">
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 italic">{{ __('client.teacher_profile.language_label') }}</span>
                            <span class="font-medium">{{ __('client.teacher_profile.native_english') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 italic">{{ __('client.teacher_profile.classes_label') }}</span>
                            <span class="font-medium">IELTS, Giao tiếp</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 italic">{{ __('client.teacher_profile.schedule_label') }}</span>
                            <span class="text-green-600 font-bold">{{ __('client.teacher_profile.available_msg') }}</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @auth
                            <a href="{{ route('booking') }}"
                                class="w-full py-4 bg-blue-600 block text-center text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                                {{ __('client.teacher_profile.book_now') }}
                            </a>
                        @endauth

                        @guest

                            <button @Click="showRegister = true"
                                class="w-full py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                                {{ __('client.teacher_profile.trial_register') }}
                            </button>
                        @endguest
                    </div>

                    <p class="text-center text-[10px] text-gray-400 mt-6 px-4 uppercase tracking-tighter">
                        {{ __('client.teacher_profile.money_back') }}
                    </p>
                </div>
            </div>

        </div>
    </main>

@endsection

@section('scripts')
    <script src="https://vjs.zencdn.net/8.23.4/video.min.js"></script>

@endsection
