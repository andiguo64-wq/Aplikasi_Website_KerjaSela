<?php
namespace App\Services;

class RecommendationService
{
    /**
     * Rule-based job matching against student preferences, skills, location, job type, and schedule.
     *
     * @return array{score:int, reasons:string[]}
     */
    public function scoreJob(array $studentProfile, array $job, array $jobSkills = []): array
    {
        $score = 0;
        $reasons = [];

        $prefCategories = json_decode((string) ($studentProfile['preferred_categories'] ?? '[]'), true) ?: [];
        $prefJobTypes = json_decode((string) ($studentProfile['preferred_job_types'] ?? '[]'), true) ?: [];
        $studentSkills = json_decode((string) ($studentProfile['skills'] ?? '[]'), true) ?: [];
        $studentSchedule = json_decode((string) ($studentProfile['available_schedule'] ?? '[]'), true) ?: [];
        $studentLocation = mb_strtolower(trim((string) ($studentProfile['location'] ?? '')));

        // 1. Kategori minat (25 poin)
        if (in_array((int) ($job['category_id'] ?? 0), array_map('intval', $prefCategories), true)) {
            $score += 25;
            $reasons[] = 'Sesuai kategori minat (' . ($job['category_name'] ?? 'Bidang pilihan') . ')';
        }

        // 2. Keterampilan (hingga 30 poin)
        $normalizedStudentSkills = array_map(static fn ($s) => mb_strtolower(trim((string) $s)), $studentSkills);
        $matchedSkills = [];
        foreach ($jobSkills as $js) {
            $needle = mb_strtolower(trim((string) $js));
            if ($needle !== '' && in_array($needle, $normalizedStudentSkills, true)) {
                $matchedSkills[] = $js;
            }
        }
        if ($matchedSkills !== []) {
            $skillScore = min(30, count($matchedSkills) * 12);
            $score += $skillScore;
            $reasons[] = 'Skill cocok: ' . implode(', ', array_slice($matchedSkills, 0, 3));
        }

        // 3. Jadwal mahasiswa (20 poin)
        $jobDays = json_decode((string) ($job['schedule_days'] ?? '[]'), true) ?: [];
        $jobShifts = json_decode((string) ($job['schedule_shifts'] ?? '[]'), true) ?: [];
        $jobScheduleTokens = array_unique(array_merge($jobDays, $jobShifts));
        $matchedSchedule = array_values(array_intersect($studentSchedule, $jobScheduleTokens));
        if ($matchedSchedule !== []) {
            $score += 20;
            $reasons[] = 'Jadwal cocok (' . implode(', ', array_slice($matchedSchedule, 0, 2)) . ')';
        } elseif (in_array('Fleksibel', $jobScheduleTokens, true)) {
            $score += 12;
            $reasons[] = 'Jadwal kerja fleksibel';
        }

        // 4. Lokasi / Remote (15 poin)
        $jobLocation = mb_strtolower(trim((string) ($job['location'] ?? '')));
        if (($job['work_mode'] ?? '') === 'remote') {
            $score += 15;
            $reasons[] = 'Dapat dikerjakan secara remote';
        } elseif ($studentLocation !== '' && $jobLocation !== '' && (str_contains($jobLocation, $studentLocation) || str_contains($studentLocation, $jobLocation))) {
            $score += 15;
            $reasons[] = 'Lokasi sesuai (' . ($job['location'] ?? '') . ')';
        }

        // 5. Jenis pekerjaan (10 poin)
        if (in_array($job['job_type'] ?? '', $prefJobTypes, true)) {
            $score += 10;
            $reasons[] = 'Tipe kerja sesuai (' . job_type_label((string) $job['job_type']) . ')';
        }

        return [
            'score' => min(100, $score),
            'reasons' => $reasons,
        ];
    }

    public function recommendForStudent(array $studentProfile, array $jobs, int $limit = 4): array
    {
        $ranked = [];
        foreach ($jobs as $job) {
            $eval = $this->scoreJob($studentProfile, $job, $job['skills'] ?? []);
            if ($eval['score'] > 0) {
                $job['match_score'] = $eval['score'];
                $job['match_reasons'] = $eval['reasons'];
                $ranked[] = $job;
            }
        }

        usort($ranked, static fn ($a, $b) => $b['match_score'] <=> $a['match_score']);
        return array_slice($ranked, 0, $limit);
    }
}
