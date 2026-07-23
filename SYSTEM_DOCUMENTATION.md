# CCDI TABULATION SYSTEM - COMPLETE DOCUMENTATION

## PROJECT OVERVIEW

**Project Name:** CCDI Tabulation System  
**Type:** Final Project (Special Topics in IT)  
**Framework:** Laravel 13.19.0 (PHP 8.5.7)  
**Database:** SQLite  
**Deadline:** July 24, 2026  

The CCDI Tabulation System is a web-based application designed to manage beauty pageant contests, collect scores from judges, tabulate results by exposure (rounds), and generate comprehensive reports and rankings.

---

## 1. SYSTEM ARCHITECTURE

### 1.1 Technology Stack
- **Backend:** Laravel Framework (PHP)
- **Frontend:** Blade Templates with Bootstrap 5
- **Database:** SQLite with migrations
- **Server:** PHP Development Server (`php artisan serve`)

### 1.2 Folder Structure
```
app/
├── Http/Controllers/
│   ├── ContestController.php      (Main admin logic)
│   └── JudgeController.php         (Judge portal logic)
└── Models/                         (Database models)
    ├── Contest.php
    ├── Exposure.php
    ├── Criterion.php
    ├── Contestant.php
    ├── Judge.php
    └── Score.php

resources/views/
├── layouts/
│   └── app.blade.php              (Master layout)
├── contests/
│   ├── index.blade.php            (Contest list)
│   ├── create.blade.php           (Create contest form)
│   ├── settings.blade.php         (Contest configuration)
│   ├── tabulate.blade.php         (Score display)
│   ├── results.blade.php          (Results display)
│   ├── print-*.blade.php          (Print reports)
└── judge/
    ├── login.blade.php            (Judge login)
    └── score.blade.php            (Judge scoring form)

database/
├── migrations/                    (Database schema)
└── seeders/

routes/
└── web.php                        (All routes)
```

---

## 2. CORE FEATURES EXPLAINED

### 2.1 CONTEST SETUP

**What it does:**
- Create a new pageant/contest
- Set contest type (single, double, or group)
- Configure number of judges and contestants
- Add optional branding (logos, tabulator name)

**Routes:**
- `GET /` → See all contests
- `GET /contests/create` → Create new contest form
- `POST /contests` → Save new contest
- `GET /contests/{contest}/settings` → Edit contest settings

**Database Table: contests**
```
id              - Auto-increment ID
name            - Contest name (e.g., "Miss Universe")
type            - Contest type: 'single', 'double', or 'group'
judge_count     - Number of judges (e.g., 5)
contestant_count - Number of contestants (e.g., 10)
tabulator_name  - Name of person tabulating scores
logo            - Contest logo file path
pageant_logo    - Pageant logo file path
active          - Boolean: is contest active?
completed       - Boolean: is contest finished?
timestamps      - created_at, updated_at
```

**Example:**
```
Name: Miss Universe 2026
Type: Double (Male/Female)
Judges: 5
Contestants: 20
Tabulator: Maria Santos
Status: Active
```

---

### 2.2 EXPOSURE MANAGEMENT

**What it does:**
- Define rounds/exposures (e.g., Swimwear, Evening Gown, Interview)
- Set order and configure final rounds
- Lock/unlock exposures to control scoring

**Routes:**
- `POST /contests/{contest}/exposures` → Add exposure
- `POST /contests/{contest}/exposures/{exposure}/toggle-lock` → Lock/unlock

**Database Table: exposures**
```
id                      - Auto-increment ID
contest_id              - Foreign key to contests
name                    - Exposure name (e.g., "Swimwear")
order                   - Display order (1, 2, 3...)
is_final                - Boolean: is this a final round?
carry_over_percentage   - % to carry over from previous exposure
top_n_qualifiers        - Only top N contestants advance (optional)
locked                  - Boolean: is scoring locked?
timestamps              - created_at, updated_at
```

**Example Exposures:**
1. Swimwear (Round 1) - Open - 0% carry-over
2. Evening Gown (Round 2) - Open - 0% carry-over
3. Final Interview (Round 3 - Final) - Open - 50% carry-over from previous

**Lock/Unlock:**
- LOCKED = Judges cannot submit scores
- OPEN = Judges can submit scores

---

### 2.3 CRITERIA AND SCORING

**What it does:**
- Define scoring criteria for each exposure
- Set percentage weight (e.g., "Presentation" = 40%)
- Set min/max scores (e.g., 1-10)

**Routes:**
- `POST /contests/{contest}/exposures/{exposure}/criteria` → Add criterion

**Database Table: criteria**
```
id          - Auto-increment ID
exposure_id - Foreign key to exposures
name        - Criterion name (e.g., "Elegance")
percentage  - Weight percentage (0-100)
min_score   - Minimum score value (e.g., 1)
max_score   - Maximum score value (e.g., 10)
order       - Sort order for display
timestamps  - created_at, updated_at
```

**Example Criteria for Swimwear:**
1. Elegance (40%) - 1-10 scale
2. Body Fitness (30%) - 1-10 scale
3. Poise (20%) - 1-10 scale
4. Smile (10%) - 1-10 scale
**Total: 100%**

**Scoring Formula:**
```
For each criterion:
- Average score across all judges
- Multiply by percentage weight
- Sum all weighted averages = Exposure Total
```

---

### 2.4 CONTESTANTS

**What it does:**
- Add contestants to contest
- Assign contestant numbers
- Store names, optional second names, team affiliations

**Routes:**
- `POST /contests/{contest}/contestants` → Add contestant

**Database Table: contestants**
```
id           - Auto-increment ID
contest_id   - Foreign key to contests
number       - Contestant number (e.g., 1, 2, 3)
name         - Contestant name
second_name  - Optional second name (for double contests)
team_name    - Team/region affiliation
gender       - Optional: 'male', 'female' (for double contests)
timestamps   - created_at, updated_at
```

**Example:**
- #1 - Zoe - Team A
- #2 - Gigi - Team B
- #3 - Sarah - Team C

---

### 2.5 JUDGES

**What it does:**
- Add judges to contest
- Generate unique access codes for each judge
- Track which judge submitted which scores

**Routes:**
- `POST /contests/{contest}/judges` → Add judge

**Database Table: judges**
```
id           - Auto-increment ID
contest_id   - Foreign key to contests
access_code  - Unique code for login (e.g., "JUDGE001")
timestamps   - created_at, updated_at
```

**Example:**
- Judge 1: Access Code = "JUDGE001"
- Judge 2: Access Code = "JUDGE002"
- Judge 3: Access Code = "JUDGE003"
- Judge 4: Access Code = "JUDGE004"
- Judge 5: Access Code = "JUDGE005"

---

### 2.6 SCORES

**What it does:**
- Store individual scores from each judge for each contestant and criterion
- Track which judge gave which score
- Allow calculation of averages and totals

**Routes:**
- `POST /judge/score/{exposure}` → Submit scores

**Database Table: scores**
```
id              - Auto-increment ID
contest_id      - Foreign key to contests
exposure_id     - Foreign key to exposures
contestant_id   - Foreign key to contestants
judge_id        - Foreign key to judges
criterion_id    - Foreign key to criteria
value           - Score value (e.g., 8.5)
timestamps      - created_at, updated_at
```

**Example:**
- Judge 1 scores Contestant 1 on Elegance (8.5) in Swimwear exposure
- Judge 2 scores Contestant 1 on Elegance (9.0) in Swimwear exposure
- Judge 3 scores Contestant 1 on Elegance (8.0) in Swimwear exposure
- **Average for Elegance:** (8.5 + 9.0 + 8.0) / 3 = **8.5**

---

## 3. HOW THE SYSTEM WORKS

### 3.1 ADMINISTRATOR WORKFLOW

**Step 1: Create a Contest**
```
Admin goes to "/" → Clicks "New Contest"
Fills form:
- Contest Name: "Miss Universe 2026"
- Type: "Double"
- Number of Judges: 5
- Number of Contestants: 20
- Tabulator Name: "Maria Santos"
```

**Step 2: Contest Settings**
```
Goes to Contest Settings
Adds Contestants tab:
- #1, Zoe, Team A
- #2, Gigi, Team B
- #3, Sarah, Team C
(etc. - total 20 contestants)

Adds Judges tab:
- JUDGE001
- JUDGE002
- JUDGE003
- JUDGE004
- JUDGE005

Adds Exposures tab:
- Swimwear (Round 1)
  - Criteria: Elegance (40%), Fitness (30%), Poise (20%), Smile (10%)
- Evening Gown (Round 2)
  - Criteria: Design (40%), Fit (30%), Elegance (20%), Presence (10%)
- Final Interview (Round 3 - Final)
  - Criteria: Answer Quality (50%), Confidence (30%), Charisma (20%)
  - Carry-over: 30% from previous exposures
```

**Step 3: Activate Contest**
```
Admin clicks "Activate Contest" button
Contest status changes from "Setup" to "Active"
```

**Step 4: Judges Enter Scores**
```
Judges login at /judge with their access code
Score contestants for available exposure
Submit scores

Example:
Judge 1 scores:
- Contestant 1: Elegance=9, Fitness=8, Poise=8, Smile=9
- Contestant 2: Elegance=8, Fitness=9, Poise=9, Smile=8
etc.
```

**Step 5: View Tabulation**
```
Admin goes to "Tabulate" page
Sees scores for all contestants across all criteria
System shows weighted totals for each exposure
```

**Step 6: View Results**
```
Admin goes to "Results" page
Sees rankings for each exposure
Totals calculated based on weighted criteria
```

**Step 7: Generate Reports and Print**
```
Admin can print:
- Score sheets (all scores from all judges)
- Results reports (totals by exposure)
- Rankings (final placement)
```

**Step 8: Mark as Completed**
```
After all scoring, admin clicks "Mark as Completed"
Contest closed, no more changes allowed
```

---

### 3.2 JUDGE WORKFLOW

**Step 1: Judge Receives Code**
```
Admin gives Judge their access code
Example: "JUDGE001"
```

**Step 2: Judge Logs In**
```
Judge goes to /judge
Sees login form
Enters access code: "JUDGE001"
System authenticates and stores judge session
```

**Step 3: Judge Enters Scores**
```
Judge sees scoring interface with:
- Current exposure name (e.g., "Swimwear")
- All contestants listed
- Criteria columns for each criterion

Judge fills in scores:
Contestant #1 (Zoe):
  - Elegance: 9
  - Fitness: 8
  - Poise: 8
  - Smile: 9

Contestant #2 (Gigi):
  - Elegance: 8
  - Fitness: 9
  - Poise: 9
  - Smile: 8

(etc. for all contestants)
```

**Step 4: Judge Submits Scores**
```
Judge clicks "Submit Scores"
System saves all scores to database
Judge sees confirmation message
Judge can logout
```

**Step 5: Judge Scores Next Exposure (if available)**
```
If there's another exposure to score:
- Judge logs back in
- Scores next exposure
- Submits

Note: Each judge scores independently
      If exposure is locked, judge cannot score
```

---

## 4. SCORING CALCULATION LOGIC

### 4.1 Single Criterion Average
```
For Criterion "Elegance" in "Swimwear" for "Contestant 1":

Judge 1: 9.0
Judge 2: 8.5
Judge 3: 9.5
Judge 4: 8.0
Judge 5: 9.0

Average = (9.0 + 8.5 + 9.5 + 8.0 + 9.0) / 5 = 8.8
```

### 4.2 Exposure Total (Weighted Sum)
```
For Contestant 1 in Swimwear exposure:

Elegance (40% weight):
  Average: 8.8
  Weighted: 8.8 × 0.40 = 3.52

Fitness (30% weight):
  Average: 8.5
  Weighted: 8.5 × 0.30 = 2.55

Poise (20% weight):
  Average: 8.2
  Weighted: 8.2 × 0.20 = 1.64

Smile (10% weight):
  Average: 8.9
  Weighted: 8.9 × 0.10 = 0.89

EXPOSURE TOTAL = 3.52 + 2.55 + 1.64 + 0.89 = 8.60
```

### 4.3 Multiple Exposures with Carry-Over
```
If Final Interview has 30% carry-over from previous:

Contestant 1:
- Swimwear Total: 8.60
- Evening Gown Total: 8.50

Final Interview (with 30% carry-over):
- Raw Final Score: 8.70
- Carry-over Amount: (8.60 + 8.50) / 2 × 0.30 = 2.55
- FINAL SCORE = 8.70 + 2.55 = 11.25
```

### 4.4 Grand Total (All Exposures)
```
Contestant 1 Final Rankings:

Swimwear: 8.60
Evening Gown: 8.50
Final Interview: 11.25

GRAND TOTAL = 8.60 + 8.50 + 11.25 = 28.35

Rankings:
1st Place: Contestant X - 29.50
2nd Place: Contestant 1 - 28.35
3rd Place: Contestant Y - 27.80
```

---

## 5. DATABASE RELATIONSHIPS

```
Contest
├── ┌─ 1 to Many ─→ Exposures
├── ├─ 1 to Many ─→ Contestants
├── ├─ 1 to Many ─→ Judges
└── └─ 1 to Many ─→ Scores

Exposure
├── ┌─ 1 to Many ─→ Criteria
└── └─ 1 to Many ─→ Scores

Contestant
└── └─ 1 to Many ─→ Scores

Judge
└── └─ 1 to Many ─→ Scores

Criterion
└── └─ 1 to Many ─→ Scores

Score
├── Belongs to Contest
├── Belongs to Exposure
├── Belongs to Contestant
├── Belongs to Judge
└── Belongs to Criterion (nullable)
```

---

## 6. ALL ROUTES EXPLAINED

### 6.1 Admin Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/` | GET | Dashboard - list all contests |
| `/contests/create` | GET | Show create contest form |
| `/contests` | POST | Save new contest |
| `/contests/{contest}/settings` | GET | Contest configuration page |
| `/contests/{contest}/update` | POST | Update contest details |
| `/contests/{contest}/activate` | POST | Activate contest |
| `/contests/{contest}/complete` | POST | Mark contest as completed |
| `/contests/{contest}/contestants` | POST | Add contestant |
| `/contests/{contest}/judges` | POST | Add judge |
| `/contests/{contest}/exposures` | POST | Add exposure |
| `/contests/{contest}/exposures/{exposure}/criteria` | POST | Add criterion |
| `/contests/{contest}/exposures/{exposure}/toggle-lock` | POST | Lock/unlock exposure |
| `/contests/{contest}/tabulate` | GET | View score tabulation |
| `/contests/{contest}/results` | GET | View results/rankings |
| `/contests/{contest}/print-scores` | GET | Print score sheet |
| `/contests/{contest}/print-results` | GET | Print results report |
| `/contests/{contest}/print-rankings` | GET | Print final rankings |

### 6.2 Judge Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/judge` | GET | Judge login form |
| `/judge/login` | POST | Authenticate judge |
| `/judge/score` | GET | Judge scoring form |
| `/judge/score/{exposure}` | POST | Submit judge scores |
| `/judge/logout` | POST | Judge logout |

---

## 7. ALL VIEWS EXPLAINED

### 7.1 Admin Views

**layouts/app.blade.php** (Master Layout)
- Navigation bar
- Alert messages display
- Bootstrap CSS/JS
- Footer

**contests/index.blade.php** (Contest Dashboard)
- Table of all contests
- Contest status (Setup/Active/Completed)
- Buttons to access settings, tabulate, results

**contests/create.blade.php** (Create Contest)
- Form to create new contest
- Input fields for name, type, judges, contestants
- Validation error display

**contests/settings.blade.php** (Contest Configuration)
- 4 tabs: Settings, Contestants, Judges, Exposures
- Edit contest details
- Add/list contestants
- Add/list judges with access codes
- Add/manage exposures and criteria
- Lock/unlock buttons for each exposure

**contests/tabulate.blade.php** (Score Tabulation)
- Table showing all scores for each exposure
- Rows = Contestants
- Columns = Criteria
- Shows averaged scores and weighted totals
- Useful for viewing raw scoring data

**contests/results.blade.php** (Results)
- Shows rankings for each exposure
- Displays calculated totals
- Can see how contestants ranked in each round

**contests/print-*.blade.php** (Print Reports)
- Print-friendly versions of scores, results, rankings
- Larger fonts and formatting for printing
- Hides non-printing elements

### 7.2 Judge Views

**judge/login.blade.php** (Judge Login)
- Simple login form
- Input for access code
- Error messages if code invalid

**judge/score.blade.php** (Judge Scoring Form)
- Table with contestants and criteria
- Input fields for each score
- Min/max displayed per criterion
- Submit button to save scores
- Shows if exposure is locked or no criteria defined

---

## 8. FILE LOCATIONS & MODIFICATIONS

### Backend Files
```
app/Http/Controllers/
  - ContestController.php     (25 methods for admin functionality)
  - JudgeController.php       (5 methods for judge login/scoring)

app/Models/
  - Contest.php               (1 to Many: exposures, contestants, judges, scores)
  - Exposure.php              (1 to Many: criteria, scores)
  - Contestant.php            (1 to Many: scores)
  - Judge.php                 (1 to Many: scores)
  - Criterion.php             (1 to Many: scores - implicit)
  - Score.php                 (Belongs to: contest, exposure, contestant, judge, criterion)
```

### Frontend Files
```
resources/views/
  - layouts/app.blade.php                      (Master layout)
  - contests/index.blade.php                   (Dashboard)
  - contests/create.blade.php                  (Create form)
  - contests/settings.blade.php                (Configuration)
  - contests/tabulate.blade.php                (Tabulation view)
  - contests/results.blade.php                 (Results view)
  - contests/print-scores.blade.php            (Print scores report)
  - contests/print-results.blade.php           (Print results report)
  - contests/print-rankings.blade.php          (Print final rankings)
  - judge/login.blade.php                      (Judge login)
  - judge/score.blade.php                      (Judge scoring)
```

### Database Files
```
database/migrations/
  - 0001_01_01_000000_create_users_table.php
  - 0001_01_01_000001_create_cache_table.php
  - 0001_01_01_000002_create_jobs_table.php
  - 2026_07_12_061132_create_contests_table.php
  - 2026_07_12_061134_create_exposures_table.php
  - 2026_07_12_061136_create_criteria_table.php
  - 2026_07_12_061137_create_contestants_table.php
  - 2026_07_12_061139_create_judges_table.php
  - 2026_07_12_061140_create_scores_table.php

database/seeders/
  - DatabaseSeeder.php        (Optional: seed test data)
```

### Configuration
```
routes/
  - web.php                   (All routes defined here)

config/
  - app.php                   (App configuration)
  - database.php              (SQLite configuration)
  - auth.php                  (Authentication)
  - session.php               (Session storage)
```

---

## 9. KEY ALGORITHMS

### 9.1 Score Calculation (Core Formula)
```php
// Calculate exposure total for a contestant
$exposureTotal = 0;
foreach($exposure->criteria as $criterion) {
    // Get average score from all judges for this criterion
    $criterionAvg = Score::where('exposure_id', $exposure->id)
                         ->where('contestant_id', $contestant->id)
                         ->where('criterion_id', $criterion->id)
                         ->avg('value');
    
    // Weight by percentage
    $weighted = $criterionAvg * ($criterion->percentage / 100);
    $exposureTotal += $weighted;
}
return $exposureTotal;
```

### 9.2 Carry-Over Calculation (Final Round)
```php
if($exposure->is_final && $exposure->carry_over_percentage > 0) {
    // Get average of previous exposures
    $previousAverage = $contest->exposures()
        ->where('order', '<', $exposure->order)
        ->avg('score_for_contestant'); // simplified
    
    // Calculate carry-over
    $carryOver = $previousAverage * ($exposure->carry_over_percentage / 100);
    
    // Add to final score
    $finalScore = $rawFinalExposureScore + $carryOver;
}
```

### 9.3 Overall Ranking
```php
// Get all contestants with their grand totals
$results = $contest->contestants->map(function($contestant) use ($contest) {
    $grandTotal = 0;
    foreach($contest->exposures as $exposure) {
        $grandTotal += calculateExposureTotal($contestant, $exposure);
    }
    return [
        'contestant' => $contestant,
        'total' => $grandTotal
    ];
})->sortByDesc('total')->values();

// Rank them
$rankings = $results->map(function($item, $index) {
    return [
        'rank' => $index + 1,
        'contestant' => $item['contestant'],
        'total' => $item['total']
    ];
});
```

---

## 10. VALIDATION & SECURITY

### 10.1 Input Validation
```php
// When creating contest
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'type' => 'required|in:single,double,group',
    'num_judges' => 'required|integer|min:1',
    'num_contestants' => 'required|integer|min:1',
]);

// When submitting scores
$validated = $request->validate([
    'scores' => 'nullable|array',
    'scores.*' => 'nullable|array',
    'scores.*.*' => 'nullable|numeric',
]);

// When adding criteria
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'percentage' => 'required|numeric|min:0|max:100',
    'min_score' => 'required|numeric',
    'max_score' => 'required|numeric|gt:min_score',
]);
```

### 10.2 Judge Authentication
```php
// Judge must login with valid access code
$judge = Judge::where('access_code', $accessCode)->first();
if(!$judge) {
    return redirect()->back()->with('error', 'Invalid access code');
}

// Store judge session
session(['judge_id' => $judge->id, 'contest_id' => $judge->contest_id]);

// Verify on every action
if(!session('judge_id')) {
    return redirect()->route('judge.loginForm');
}
```

### 10.3 Exposure Locking
```php
// Prevent scoring if exposure is locked
if($exposure->locked) {
    return back()->withErrors(['error' => 'This exposure is locked.']);
}
```

---

## 11. HOW TO USE THE SYSTEM

### Quick Start Guide

**1. Start the server:**
```bash
php artisan serve
```

**2. Open browser to:** `http://127.0.0.1:8000`

**3. Create a contest:**
- Click "New Contest"
- Fill form (name, type, judges, contestants)
- Click "Create Contest"

**4. Configure contest:**
- Go to Settings
- Add Contestants (Contestants tab)
- Add Judges (Judges tab)
- Add Exposures (Exposures tab)
- Add Criteria for each exposure

**5. Activate contest:**
- Click "Activate Contest"

**6. Judges score:**
- Go to `/judge`
- Enter access code
- Fill in scores
- Submit

**7. View results:**
- Admin: Go to Tabulation, Results, or Print reports
- See all scores and rankings

---

## 12. TECHNICAL IMPLEMENTATION DETAILS

### 12.1 Session Management
```php
// Judge login creates session
session(['judge_id' => $judge->id, 'contest_id' => $judge->contest_id]);

// Check session on every judge action
if(!session('judge_id')) redirect to login;

// Logout clears session
session()->forget(['judge_id', 'contest_id']);
```

### 12.2 Database Relationships
```php
// Access nested data
$contest->exposures;           // Get all exposures
$exposure->criteria;           // Get all criteria
$exposure->scores;             // Get all scores for exposure
$contestant->scores;           // Get all scores for contestant
$judge->scores;                // Get all scores by judge
```

### 12.3 Form Array Structure
```html
<!-- Input names create nested arrays -->
<input name="scores[1][3]">    <!-- Contestant 1, Criterion 3 -->
<input name="scores[2][3]">    <!-- Contestant 2, Criterion 3 -->
<input name="scores[1][4]">    <!-- Contestant 1, Criterion 4 -->

<!-- In controller, accessed as: -->
$scores[1][3] = value
$scores[2][3] = value
$scores[1][4] = value
```

### 12.4 Blade Template Features
```php
@foreach($exposures as $exposure)
    // Loop through each exposure
    @foreach($exposure->criteria as $criterion)
        // Loop through criteria for this exposure
    @endforeach
@endforeach

// Conditional rendering
@if($exposure->locked)
    Exposure is locked
@else
    Exposure is open
@endif

// Null coalescing
{{ $score ?? 'No score' }}
```

---

## 13. ERROR HANDLING

### Common Errors & Solutions

**1. "View not found: layouts.app"**
- Solution: Create [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php)

**2. "SQLSTATE[HY000]: General error: 1 no such table: contests"**
- Solution: Run `php artisan migrate`

**3. "Invalid access code"**
- Solution: Admin must add judges with access codes first

**4. "No scoring criteria have been defined"**
- Solution: Admin must add criteria to exposure first

**5. "Scores not showing"**
- Solution: Verify scores were submitted, check database column names

---

## 14. FUTURE ENHANCEMENTS

- Email notifications to judges
- SMS updates on scoring progress
- Live dashboard with real-time updates
- PDF report generation
- User roles/permissions system
- Statistics and analytics
- Mobile app for judges
- Video playback during scoring
- Tied score handling
- Multiple contest categories

---

## 15. PROJECT SUMMARY

This CCDI Tabulation System is a complete web application that:

✅ Manages contest setup and configuration  
✅ Allows judges to submit scores securely  
✅ Calculates weighted scores automatically  
✅ Handles multiple exposures/rounds  
✅ Supports carry-over percentages  
✅ Generates rankings and reports  
✅ Prevents scoring after exposure lock  
✅ Provides print-friendly reports  
✅ Uses Laravel MVC architecture  
✅ Stores data in SQLite database  

The system is complete, functional, and ready for production use in managing beauty pageant scoring and tabulation.

---

**END OF DOCUMENTATION**

**Project By:** [Your Name]  
**Date Completed:** July 12, 2026  
**Teacher:** [Teacher Name]  
**Subject:** Special Topics in IT (Final Project)
