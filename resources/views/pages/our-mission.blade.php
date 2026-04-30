@extends('layouts.master_layout')

@section('content')
    <div class="bg-bubble bg-[#bfc0c1]">
        <div class="container">
            <h3 class="font-bold text-3xl lg:text-4xl text-primary text-start mb-8 pt-14">
                {{-- {!! html_entity_decode($data['titleEn']) !!} --}}
                {!! html_entity_decode(app()->getLocale() == 'ar' ? $data['titleAr'] : $data['titleEn']) !!}
            </h3>
            <div class="bg-[#e2e2e2] flex items-center justify-between p-8 gap-6">
                <p class=" mx-auto text-[#212529] text-sm lg:text-base text-justify">
                    {{-- {{ $data['descEn'] }} --}}
                    {{ lang() == 'ar' && !empty($data['descEn']) ? $data['descAr'] : $data['descEn'] }}
                </p>
                <div class="max-w-[25%]">
                    <img src="{{ asset('assets/imgs/jusour_logo-02.png') }}" class="max-w-full h-auto" alt="">

                </div>
            </div>
            <div class="grid lg:grid-cols-2   py-8">
                @foreach ($data['data'] as $key => $item)
                    @php
                        $titleArray =
                            lang() == 'ar' && !empty($item['titleAr'])
                                ? explode(' ', $item['titleAr'])
                                : explode(' ', $item['titleEn']);
                    @endphp
                    <div class="px-4">
                        <div
                            class="hover-mv flex flex-col justify-between items-center text-start hover:bg-secondary  hover:shadow-md text-white px-8 py-12 h-full bg-secondary">
                            <div class="w-full flex gap-8">
                                <div class="min-h-[136px] min-w-[136px]">
                                    @if (file_exists(public_path('assets/imgs/' . $item['logo'])))
                                        <img src="{{ asset('assets/imgs/' . $item['logo']) }}" class="mx-auto"
                                            alt="{{ $item['logo'] }}">
                                    @elseif(file_exists(public_path('storage/uploads/pages/' . $item['logo'])))
                                        <img class="mx-auto" src="{{ asset('storage/uploads/pages/' . $item['logo']) }}"
                                            alt="{{ $item['logo'] }}">
                                    @else
                                        <img class="mx-auto" src="{{ asset('assets/imgs/avatar.png') }}" alt="avatar.png">
                                    @endif
                                </div>

                                <div class="text-sm font-light  text-white">
                                    <div class=" font-bold text-2xl mb-4 text-white">
                                        @foreach ($titleArray as $k => $title)
                                            @if ($k % 2 == 0)
                                                {{ $title }}
                                            @else
                                                <span class="text-white"> {{ $title }}</span>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="text-justify text-base">
                                        {{ lang() == 'ar' && !empty($item['descAr']) ? $item['descAr'] : $item['descEn'] }}
                                    </div>
                                </div>
                            </div>
                            {{-- @if (file_exists(public_path('assets/imgs/' . $item['logo'])))
                            <img src="{{ asset('assets/imgs/'.$item['logo']) }}" class="max-w-16 lg:mt-16" alt="{{ $item['logo'] }}">
                        @elseif(file_exists(public_path('storage/uploads/pages/'.$item['logo'])))
                            <img class="max-w-16 lg:mt-16" src="{{ asset('storage/uploads/pages/'.$item['logo']) }}" alt="{{ $item['logo'] }}">
                        @else
                            <img class="max-w-16 lg:mt-16" src="{{ asset('assets/imgs/avatar.png') }}" alt="avatar.png">
                        @endif --}}
                        </div>
                    </div>
                @endforeach
                <div class="col-span-3  mt-8 px-4">
                    <div class="text-white px-8 py-12 bg-secondary text-center">
                        <figure class="mb-4 about-core"> <img class="img-fluid"
                                src="{{ asset('assets/imgs/core-values.svg') }}" width="136" height="136">
                        </figure>
                        <h3 class="font-bold text-2xl mb-4 text-white">
                            {{ __('Our Values') }}

                        </h3>
                        <p class="  text-base mb-4 text-center">
                            {{ __('People, Empowerment, Sustainable Innovative Future') }}</p>
                        <p class="  text-base text-center">
                            {{ __('value desc') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
