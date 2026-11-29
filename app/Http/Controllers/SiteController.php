<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Ashcroft Scene Recovery will follow up as soon as possible — for emergencies call (602) 555-0147.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'crime-scene-cleanup' => [
                'title' => 'Crime Scene Cleanup',
                'summary' => 'Full-scene remediation after law enforcement releases the site.',
                'body' => 'Ashcroft isolates affected zones, removes contaminated materials, and applies EPA-registered disinfectants before odor control and reconstruction handoff. Families and property managers get discreet unmarked arrivals, documented chain-of-custody for regulated waste, and a space returned to safe occupancy standards.',
                'image' => 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?auto=format&fit=crop&w=1600&q=80',
            ],
            'homicide-trauma-remediation' => [
                'title' => 'Homicide & Trauma Remediation',
                'summary' => 'Containment, removal, and disinfection of trauma environments.',
                'body' => 'We treat hard surfaces, soft goods, and porous materials with chemistry matched to bloodborne pathogen risk. When needed, Ashcroft uses ATP sampling to verify reduction before releasing the site. Porous items that cannot be disinfected are bagged, manifested, and disposed through licensed medical waste partners.',
                'image' => 'https://images.unsplash.com/photo-1583947215259-38e31be8741a?auto=format&fit=crop&w=1600&q=80',
            ],
            'suicide-unattended-death' => [
                'title' => 'Suicide & Unattended Death',
                'summary' => 'Compassionate cleanup with discreet unmarked arrivals.',
                'body' => 'Unattended death scenes often combine fluids, odor, and porous saturation. Ashcroft stages progressive clearing, separates regulated waste, and disinfects structural surfaces so families and property managers can regain a safe, respectful space.',
                'image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1600&q=80',
            ],
            'blood-fluid-remediation' => [
                'title' => 'Blood & Fluid Remediation',
                'summary' => 'ATP-aware cleaning of blood and other potentially infectious materials.',
                'body' => 'From stairwells to carpet pads, Ashcroft remediates blood and OPIM with hospital-grade chemistry, proper dwell times, and documented verification when insurers or property managers require it.',
                'image' => 'https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1600&q=80',
            ],
            'vehicle-crime-scene' => [
                'title' => 'Vehicle Crime Scene Cleanup',
                'summary' => 'Interior remediation for cars, vans, and fleets after violent or traumatic events.',
                'body' => 'Vehicle cabins concentrate fluids into foam, carpet, and HVAC pathways. Ashcroft extracts contaminated materials, treats hard plastics and soft trim, and odor-controls before returning vehicles to service or salvage.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'forensic-residue-cleanup' => [
                'title' => 'Forensic Residue Cleanup',
                'summary' => 'Post-investigation cleanup of fingerprint dust, tear gas residue, and related materials.',
                'body' => 'After investigations conclude, fingerprint powders, chemical residues, and related debris can linger. Ashcroft coordinates safe removal and surface restoration so occupancy can resume without leftover investigation materials.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
