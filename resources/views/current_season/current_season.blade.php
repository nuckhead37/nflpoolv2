@include('partials/header')

<div style='margin-bottom:10px;'>
    <div id="current-season-page-header">
        <h2>{{ $currentSeason }} Season</h2>
    </div>
    @if ($seasonInAction && !empty($weekResults)) 
        <div id="current-season-grid-table">
            <div class="cell header">Week</div>
            <div class="cell header">Player</div>
            <div class="cell header">Score</div>

            <div class="cell header desktop-only">Leader</div>
            <div class="cell header desktop-only">Wins</div>
            <div class="cell header desktop-only">Tied</div>


            <!-- New -->
            <div class="cell header mobile-only">Record</div>
            <div class="cell header">Total</div>

            <div class="cell header"></div>
            @foreach ($weekResults as $key => $weeks)
                @foreach ($weeks as $weekKey => $week)
                    <!-- Column 1 -->
                    <div class="cell span-3 week-title">{{ $week['week'] }}</div>

                    <!-- Columns 2-7 (top row) -->
                    <div class="cell leader player-name">
                        <span>{{ $week['users'][0]['name'] }}</span>

                        @if($week['totals'][0]['class'] == 'total-leader')
                            <span class="leader-label">(Leader)</span>
                        @endif
                    </div>
                    <div class="cell leader">{{ $week['users'][0]['points'] }}</div>

                    <div class="cell {{ $week['totals'][0]['class'] }} desktop-only">
                        {{ $week['totals'][0]['name'] }}
                    </div>
                    <div class="cell leader desktop-only">{{ $week['totals'][0]['wins'] }}</div>

                    <div class="cell leader desktop-only">{{ $week['totals'][0]['tied'] }}</div>

                    <div class="cell mobile-only leader">
                        {{ $week['totals'][0]['wins'] }}-{{ $week['totals'][0]['tied'] }}
                    </div>

                    <div class="cell {{ $week['totals'][0]['class'] }}">
                        {{ $week['totals'][0]['total'] }}
                    </div>

                    <!-- Column 8 -->
                    <div class="cell span-3 no-right-border picks"><a href='picks/view/{{ $week["week"] }}'>Picks</a></div>

                    <!-- Columns 2-7 (bottom row) -->
                    <div class="cell player-name">
                        <span>{{ $week['users'][1]['name'] }}</span>

                        @if($week['totals'][1]['class'] == 'total-leader')
                            <span class="leader-label">(Leader)</span>
                        @endif
                    </div>
                    <div class="cell">{{ $week['users'][1]['points'] }}</div>

                    <div class="cell {{ $week['totals'][1]['class'] }} desktop-only">
                        {{ $week['totals'][1]['name'] }}
                    </div>
                    <div class="cell leader desktop-only">{{ $week['totals'][1]['wins'] }}</div>

                    <div class="cell leader desktop-only">{{ $week['totals'][1]['tied'] }}</div>

                    <div class="cell mobile-only leader">
                        {{ $week['totals'][1]['wins'] }}-{{ $week['totals'][1]['tied'] }}
                    </div>

                    <div class="cell {{ $week['totals'][1]['class'] }}">
                        {{ $week['totals'][1]['total'] }}
                    </div>

                    <!-- Columns 2-7 (bottom row) -->
                    <div class="cell player-name">
                        <span>{{ $week['users'][2]['name'] }}</span>

                        @if($week['totals'][2]['class'] == 'total-leader')
                            <span class="leader-label">(Leader)</span>
                        @endif
                    </div>
                    <div class="cell">{{ $week['users'][2]['points'] }}</div>

                    <div class="cell {{ $week['totals'][2]['class'] }} desktop-only">
                        {{ $week['totals'][2]['name'] }}
                    </div>
                    <div class="cell leader desktop-only">{{ $week['totals'][2]['wins'] }}</div>

                    <div class="cell leader desktop-only">{{ $week['totals'][2]['tied'] }}</div>

                    <div class="cell mobile-only leader">
                        {{ $week['totals'][2]['wins'] }}-{{ $week['totals'][2]['tied'] }}
                    </div>

                    <div class="cell {{ $week['totals'][2]['class'] }}">
                        {{ $week['totals'][2]['total'] }}
                    </div>

                    <!-- <div class="blank-row"></div> -->
                @endforeach
            @endforeach
        </div>
        <div id="current-season-mobile-tables">
            @foreach ($weekResults as $weeks)
                @foreach ($weeks as $week)
                    <div class="mobile-week">
                        <table class="mobile-results-table">
                            <thead>
                                <tr>
                                    <th>Week</th>
                                    <th>Player</th>
                                    <th>Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        @if ($i === 0)
                                            <th scope="rowgroup" rowspan="3">
                                                {{ $week['week'] }}
                                            </th>
                                        @endif
                                        <td>{{ $week['users'][$i]['name'] }}</td>
                                        <td>{{ $week['users'][$i]['points'] }}</td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>

                        <table class="mobile-total-table">
                            <thead>
                                <tr>
                                    <th class="mobile-week-leader">Leader</th>
                                    <th>Wins</th>
                                    <th>Ties</th>
                                    <th class="mobile-week-total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < 3; $i++)
                                    <tr>
                                        <td class="{{ $week['totals'][$i]['class'] }} mobile-week-leader">
                                            {{ $week['totals'][$i]['name'] }}
                                        </td>
                                        <td class="{{ $week['totals'][$i]['class'] }}">
                                            {{ $week['totals'][$i]['wins'] }}
                                        </td>
                                        <td class="{{ $week['totals'][$i]['class'] }}">
                                            {{ $week['totals'][$i]['tied'] }}
                                        </td>
                                        <td class="{{ $week['totals'][$i]['class'] }} mobile-week-total">
                                            {{ $week['totals'][$i]['total'] }}
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>

                        <div class="mobile-picks">
                            <a href='picks/view/{{ $week["week"] }}'>Picks</a>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    @else
        <div id="current-season-no-results-table">
            <h2>No weeks played yet</h2>
        </div>
    @endif

    @if ($seasonInAction && $userLoggedIn)
            @include('partials/picks_options')
    @endif
</div>

@include('partials/footer')