<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

class ReaderController extends Controller
{
    public function index()
    {
        return view('reader');
    }

    public function pdfRead(Request $request)
    {
        $request->validate([
            'pdf'  => ['required','file','mimes:pdf'],
            'duty' => ['required','string'],
        ]);


        $pdfFile = $request->file('pdf');
        $parser  = new Parser();
        $pdf     = $parser->parseFile($pdfFile->getRealPath());
        $resumeRaw = $pdf->getText();

        $resume = $this->normalize($resumeRaw);


        $requirements = $this->splitRequirements($request->duty);


        $breakdown = [];
        $total = 0;

        foreach ($requirements as $req) {
            $reqNorm = $this->normalize($req);


            [$kwScore, $hits] = $this->keywordCoverageScore($resume, $reqNorm);


            $fuzzy = $this->fuzzySimilarity($resume, $reqNorm); // 0..1


            $score = max($kwScore, $fuzzy * 0.35);
            $score = min(1, $score);

            $total += $score;

            $breakdown[] = [
                'requirement' => $req,
                'score_percent' => round($score * 100, 1),
                'matched_terms' => $hits,
                'evidence' => $this->findEvidence($resumeRaw, $hits),
            ];

        }

        $overall = count($requirements) ? ($total / count($requirements)) : 0;

//        return response()->json([
//            'overall_match_percent' => round($overall * 100, 1),
//            'requirements_count' => count($requirements),
//            'breakdown' => $breakdown,
//        ]);
        return view('reader', [
            'overall' => round($overall * 100, 1),
            'results' => $breakdown
        ]);
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/\s+/u', ' ', $text);
        return trim($text);
    }

    private function splitRequirements(string $duty): array
    {
        $lines = preg_split("/\r\n|\n|\r/", $duty);

        $lines = array_map(function ($line) {
            $line = trim($line);
            $line = preg_replace('/^[\-\*\•\>\→\s]+/u', '', $line); // remove bullets
            return trim($line);
        }, $lines);

        return array_values(array_filter($lines, fn($x) => $x !== ''));
    }

    private function keywordCoverageScore(string $resume, string $reqNorm): array
    {
        $words = preg_split('/[^a-z0-9\+\#]+/u', $reqNorm);

        $stop = [
            'you','have','and','or','to','of','in','a','an','the','that','this','with','for',
            'your','both','are','is','as','on','be','several','solid','understanding','drive',
            'interest','current','enjoy','working','team','skills','successfully','built'
        ];

        $terms = [];
        foreach ($words as $w) {
            $w = trim($w);
            if ($w === '' || mb_strlen($w) < 3) continue;
            if (in_array($w, $stop, true)) continue;
            $terms[] = $w;
        }

        $terms = array_values(array_unique($terms));
        $terms = array_slice($terms, 0, 25);

        $hits = [];
        foreach ($terms as $t) {
            if (str_contains($resume, $t)) {
                $hits[] = $t;
            }
        }

        $score = count($terms) ? (count($hits) / count($terms)) : 0;

        $score = max(0, min(1, $score));

        return [$score, $hits];
    }

    private function fuzzySimilarity(string $resume, string $reqNorm): float
    {
        $resumeSlice = mb_substr($resume, 0, 8000);
        similar_text($resumeSlice, $reqNorm, $percent);
        return max(0, min(1, $percent / 100));
    }

    private function findEvidence(string $resumeRaw, array $hits): array
    {
        $snippets = [];
        foreach (array_slice($hits, 0, 5) as $hit) {
            $pos = mb_stripos($resumeRaw, $hit);
            if ($pos !== false) {
                $start = max(0, $pos - 60);
                $snippets[] = trim(mb_substr($resumeRaw, $start, 180));
            }
        }
        return array_values(array_unique($snippets));
    }
}
