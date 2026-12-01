@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gcsehaven offers GCSE Admissions Tour, GCSE Track Enrollment, Exam Skills & Revision Block, Parent Progress Conference, After-School Exam Tutoring, and Summer GCSE Intensive across Boston, Cambridge, Brookline, Quincy & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['gcse-admissions-tour','GCSE Admissions Tour','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['gcse-track-enrollment','GCSE Track Enrollment','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['exam-skills-revision-block','Exam Skills & Revision Block','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-conference','Parent Progress Conference','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-exam-tutoring','After-School Exam Tutoring','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['summer-gcse-intensive','Summer GCSE Intensive','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
