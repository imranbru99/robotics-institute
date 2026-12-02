@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Robotinstcrest offers Robotics Aptitude Diagnostic, Kinematics Math Coaching, Sensor Literacy Block, Federal Street Fabrication Lab, Robotics Learner Cohort, and Lab Director Progress Review across Boston, Financial District, Cambridge, Somerville & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['robotics-aptitude-diagnostic','Robotics Aptitude Diagnostic','https://images.unsplash.com/photo-1485827400103-d89ca9a1aa5?auto=format&fit=crop&w=1600&q=80'],
                ['kinematics-math-coaching','Kinematics Math Coaching','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['sensor-literacy-block','Sensor Literacy Block','https://images.unsplash.com/photo-1518770660439-463619266af5?auto=format&fit=crop&w=1600&q=80'],
                ['federal-street-fabrication-lab','Federal Street Fabrication Lab','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['robotics-learner-cohort','Robotics Learner Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['lab-director-progress-review','Lab Director Progress Review','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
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
