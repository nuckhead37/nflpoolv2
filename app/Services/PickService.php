<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Models\Pick;
use Illuminate\Database\Eloquent\Collection;
use App\Models\User;
use stdClass;

class PickService
{
    public function __construct(
        private UserService $userService,
        private ScheduleService $scheduleService,
        private AdminService $adminService,
        private ResultService $resultService,
        private NflTeamService $nflTeamService
    )
    {
        //
    }

    public function getPickWeeksAvailable(
        int $weeksPerSeason
    ): array {
        $currentWeek = $this->scheduleService->getCurrentWeek();
        $picks = [];
        for ($x = $currentWeek; $x <= $weeksPerSeason; $x++) {
            $picks[] = $x;
        }
        return $picks;
    }

    public function checkPickOptions(
        bool $userLoggedIn,
        bool $seasonInAction,
        int $weeksPerSeason
    ): array {
        if ($userLoggedIn && $seasonInAction) {
            return $this->getPickWeeksAvailable(
                $weeksPerSeason
            );
        }
        return [];
    }

    public function showMakeEdit(
        array $data
    ): bool {
        if (!$data['user']) {
            return false;
        }
        return !$this->scheduleService->checkWeekPlayed(
            $data['week']
        );
    }

    public function checkPickAvailable(
        int $week,
        int $weeksPerSeason
    ): bool {
        $check = $this->adminService->checkUserAccess(
            'make picks'
        );
        if (!$check) {
            return false;
        }
        // IS THE SEASON IN ACTION? SIMILAR FUNCTION TO USE ON HOMEPAGE?

        $currentWeek = $this->scheduleService->getCurrentWeek();
        if ($week === 0 || $week < $currentWeek || $week > $weeksPerSeason) {
            return false;
        }
        return true;
    }

    /*

        THE BELOW NEEDS REWRITING ALONG WITH THE OTHER FUNCTION THAT CALLS
        getPicksByUser. NEED TO REUSE CODE CORRECTLY. 

    */
    // public function getPicksByScheduleForUsers(
    //     array $scheduleIds,
    //     Collection $users
    // ): Collection {
    //     foreach ($users as &$user) {
    //         // foreach ($schedules as $schedule) {
    //             $users['users'][] = $this->getPicksByUser(
    //                 $scheduleIds,
    //                 $user->id,
    //                 [],
    //                 false
    //             );
    //         // }
    //     }
    //     return $users;
    // }

    public function getPicksAndScheduleByWeek(
        int $week
    ): array {
        $schedules = $this->scheduleService->getScheduleByWeek(
            $week
        );

        $weekPlayed = $this->scheduleService->checkWeekPlayed(
            $week
        );

        // have the schedule so get the users, their picks and a result
        $users = $this->userService->getAllUsers();

        $scheduleIds = $this->getScheduleIds(
            $schedules
        );

        $results = $this->resultService->getGameResultsByScheduleIds(
            $scheduleIds
        );

        foreach ($schedules as &$schedule) {
            foreach ($users as $user) {
                $schedule['users'][] = $this->getPicksByUser(
                    $schedule,
                    $user->id,
                    $results,
                    $weekPlayed
                );
            }
        }

        return $schedules;
    }

    public function getScheduleIds(
        array $schedules
    ): array {
        $ids = [];
        foreach ($schedules as $schedule) {
            $ids[] = $schedule['id'];
        }
        return $ids;
    }

    private function getPicksByUser(
        array $schedule,
        int $userId,
        array $results = [],
        bool $weekPlayed = false
    ): array {
        $pickData = [];
        $pick = DB::table('picks')
            ->select(
                [
                    'user_id',
                    'team_id',
                    'points'
                ]
            )
            ->where('schedule_id', $schedule)
            ->where('user_id', $userId)
            ->first();
        // $pick = Pick::select(
        //         [
        //             'user_id',
        //             'team_id',
        //             'points'
        //         ]
        //     )
        //     ->where('schedule_id', $schedule)
        //     ->where('user_id', $userId)
        //     ->first();
            
        return [
                'user_id' => $userId,
                'team_id' => isset($pick->team_id) ? $pick->team_id : '--',
                'team' => $this->getTeamInfo(
                    $pick,
                    $schedule,
                    'normal'
                ),
                'teamShort' => $this->getTeamInfo(
                    $pick,
                    $schedule,
                    'short'
                ),
                'teamAbbreviated' => $this->getTeamInfo(
                    $pick,
                    $schedule,
                    'abbreviated'
                ),
                'points' => isset($pick->points) ? $pick->points : '--',
                'result' => $this->getWinnerFlag(
                    $schedule['id'],
                    $pick,
                    $results,
                    $weekPlayed
                )
            ];
    }

    private function getTeamInfo(
        ?stdClass $pick,
        array $schedule,
        string $type
    ): string {
        if (!$pick) {
            return '--';
        }
        switch ($type) {
            case 'short':
                return $schedule['homeId'] === $pick->team_id ? $schedule['homeShort'] : $schedule['awayShort'];
                break;
            case 'abbreviated':
                return $schedule['homeId'] === $pick->team_id ? $schedule['homeAbbreviated'] : $schedule['awayAbbreviated'];
                break;
            default:
                return $schedule['homeId'] === $pick->team_id ? $schedule['home'] : $schedule['away'];
                break;
        }
    }

    private function getWinnerFlag(
        int $scheduleId,
        ?stdClass $pick,
        array $results,
        bool $weekPlayed
    ): string {
        if (!$weekPlayed) {
            return 'none';
        }
    
        if (empty($results)) {
            return 'none';
        }
    
        if (!$pick) {
            return 'cross';
        }
    
        foreach ($results as $result) {
            if ($scheduleId === $result['schedule_id']) {
    
                if ($result['tied']) {
                    return 'half';
                }
    
                return $pick->team_id === $result['nfl_team_id']
                    ? 'tick'
                    : 'cross';
            }
        }
    
        return 'cross';
    }    
    public function enterResults(): View
    {
        $data = $this->helperService->getBasicInfo();


        // what week?


        return view('admin/enter-results', $data);
    }

    // private function buildPlayerPicks(
    //     array $games,
    //     Collection $picks
    // ): array {
    //     foreach ($games as $game)  {
    //         $

    //         foreach ($picks as $picks)  {
    //             if ($pick->schedule_id === $game['id']) {
                
    //         }

    //     }
    //     foreach ($picks as $pick) {
    //         foreach ($games as &$game) {
    //             if ($pick->schedule_id === $game['id']) {
    //                 $game['player'] = [
    //                     'team_id' => $pick->team_id,
    //                     'points' => $pick->points
    //                 ];
    //             }
    //         }
    //     }
    //     return $games;
    // }

    public function getPickValue(
        int $scheduleId,
        array $picks
    ): int {
        foreach ($picks as $pick) {
            if ((int) $pick->game === $scheduleId) {
                return $pick->pick;
            }
        }
        return 0;
    }

    public function savePickData(
        array $pickData
    ): bool {
        try {
            foreach ($pickData as $pData) {
                $existing = DB::table('picks')
                    ->where('user_id', $pData['user_id'])
                    ->where('schedule_id', $pData['schedule_id'])
                    ->first();
                
                if ($existing) {
                
                    DB::table('picks')
                        ->where('id', $existing->id)
                        ->update([
                            'team_id' => $pData['team_id'],
                            'points' => $pData['points'],
                            'updated_at' => now(),
                        ]);
                
                } else {
                
                    DB::table('picks')
                        ->insert([
                            'user_id' => $pData['user_id'],
                            'schedule_id' => $pData['schedule_id'],
                            'team_id' => $pData['team_id'],
                            'points' => $pData['points'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                
                }
            }
        } catch (Exception $e) {

        }
        return true;
    }

    public function getPickTeamInfo(
        array $pickData
    ): array {
        $picks = [];

        $nflTeams = $this->nflTeamService->getAllNflTeams();

        // Index teams by ID
        $teamsById = [];
        foreach ($nflTeams as $team) {
            $teamsById[$team['id']] = $team['full_name'];
        }

        foreach ($pickData as $row) {
            if (isset($teamsById[$row['team_id']])) {
                $picks[] = [
                    'team' => $teamsById[$row['team_id']],
                    'points' => $row['points'],
                ];
            }
        }

        // Sort descending by points
        usort($picks, function ($a, $b) {
            return $b['points'] <=> $a['points'];
        });

        return $picks;
    }
}
