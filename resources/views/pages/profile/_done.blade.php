@php
    $cards = [
        'skills'       => ['Add skills', '3x more job matches', 'bi-lightning-charge'],
        'education'    => ['Add education', 'Highest qualification is enough', 'bi-mortarboard'],
        'personal'     => ['Personal details', 'DOB, gender, address', 'bi-person-vcard'],
        'workextra'    => ['More work details', 'Salary, industry, previous jobs', 'bi-briefcase'],
        'certificates' => ['Certificates', 'Optional', 'bi-patch-check'],
    ];
@endphp
<section class="screen" id="s3">
    <div class="screen-body">
        <div class="boost-head">
            <h2>Boost your profile</h2>
            <span id="doneCount">{{ count(array_intersect(array_keys($cards), $done)) }} of {{ count($cards) }} completed</span>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @foreach ($cards as $key => $card)
                @php $isDone = in_array($key, $done, true); @endphp
                <div class="col">
                <article class="card boost-card boost-{{ $key }} {{ $isDone ? 'done' : '' }}" data-section="{{ $key }}" data-weight="{{ $weights[$key] }}">
                    <div class="bc-top">
                        <div class="bc-ic"><i class="bi {{ $card[2] }}"></i></div>
                        <span class="bc-pts">+{{ $weights[$key] }}%</span>
                    </div>
                    <div class="bc-text">
                        <strong>{{ $card[0] }}</strong>
                        <span>{{ $card[1] }}</span>
                        <em class="bc-badge">Autofilled, please review</em>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-add" data-bs-toggle="modal" data-bs-target="#modal-{{ $key }}"><i class="bi {{ $isDone ? 'bi-pencil' : 'bi-plus-lg' }}"></i> {{ $isDone ? 'Edit' : 'Add now' }}</button>
                </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
