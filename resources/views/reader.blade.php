<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV Reader</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div class="container-md container-fluid">
    <h1>CV Reader</h1>
    @if(isset($overall, $results))
        @if($overall < 50)
            <div class="alert alert-danger" role="alert">
                Score is: {{ $overall }}, Its a Bad Match, need to improve
            </div>
        @elseif($overall >= 70 || $overall <= 85)
            <div class="alert alert-info" role="alert">
                Score is: {{ $overall }}, Probability is High
            </div>
        @elseif($overall >= 90)
            <div class="alert alert-sucess" role="alert">
                Score is: {{ $overall }}, Perfect! Its a Good Match
            </div>
        @endif

        @foreach($results as $item)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <p class="fw-semibold mb-2">
                        {{ $item['requirement'] }}
                    </p>


                    <div class="progress mb-2" style="height: 22px;">
                        @php
                            $color = 'bg-danger';
                            if ($item['score_percent'] >= 70) $color = 'bg-success';
                            elseif ($item['score_percent'] >= 40) $color = 'bg-warning';
                        @endphp

                        <div class="progress-bar {{ $color }}"
                             role="progressbar"
                             style="width: {{ $item['score_percent'] }}%;">
                            {{ $item['score_percent'] }}%
                        </div>
                    </div>


                    @if(!empty($item['matched_terms']))
                        <small class="text-muted">
                            <strong>Matched:</strong>
                            {{ implode(', ', $item['matched_terms']) }}
                        </small>
                    @endif


                    @if(!empty($item['evidence']))
                        <div class="mt-2">
                            <small class="text-muted fw-semibold">Evidence:</small>
                            <ul class="mb-0">
                                @foreach($item['evidence'] as $evidence)
                                    <li><small>{{ $evidence }}</small></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <form action="{{route('pdf-read')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">Resume</label>
                <input type="file" name="pdf" class="form-control" id="" >
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Requirements/Duty</label>
                <textarea class="form-control" name="duty" id="" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    @endif

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
