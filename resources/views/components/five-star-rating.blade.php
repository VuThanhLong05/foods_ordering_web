@props(['rating' => 0]) 

    <div class="d-flex justify-content-start  gap-2"style="width:fit-content;height:fit-content;" >
        @for ($i = 1; $i <= 5; $i++)
            @php
                $percent = 0;
                if ($rating >= $i) {
                    $percent = 100;
                } elseif ($rating > ($i - 1) && $rating < $i) {
                    $percent = ($rating - ($i - 1)) * 100;
                }
                $gradientId = "grad-" . uniqid();
            @endphp
            <div style="width: 1rem; aspect-ratio: 1/1;" class="align-self-start">  
                <svg viewBox="0 0 30 30" class="w-100 h-100">
                    <defs>
                        <linearGradient id="{{ $gradientId }}">
                            <stop offset="{{ $percent }}%" stop-color="var(--bs-warning, gold)" />
                            <stop offset="{{ $percent }}%" stop-color="#dee2e6" />
                        </linearGradient>
                    </defs>
                    <path 
                        fill="url(#{{ $gradientId }})"
                        d="M23.226809 28.390899l-1.543364-9.5505903 6.600997-6.8291523-9.116272-1.4059447-4.01304-8.63019038-4.013041 8.63019038-9.116271 1.4059447 6.600997 6.8291523-1.543364 9.5505903 8.071679-4.5038874 8.071679 4.5038874z" 
                    />
                </svg>
            </div>
        @endfor
        
    </div>