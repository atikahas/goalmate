## `teams-module.md`

````markdown
# Teams Module (Laravel + Livewire)
You are an expert Laravel 12 + Livewire engineer. Continue my existing Laravel + Livewire project by building a Teams module 

This document describes the **Teams Module** for the Laravel Livewire project.  
It is inspired by:
- [stalinsantillan/laravel-soccer-compare](https://github.com/stalinsantillan/laravel-soccer-compare)
- [Edvenan/Laravel-PHP-Livewire-Sports-League-App](https://github.com/Edvenan/Laravel-PHP-Livewire-Sports-League-App)

---

## Objectives
- Allow managers/admins to **create and manage teams**.
- Each team will have:
  - Team name
  - Logo/image
  - Description
  - Associated metadata (sport type, region, etc.)
- Teams can later be linked to **players** (handled in another module).

---

## Database Schema

### Migration: `teams`
```php
Schema::create('teams', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('logo')->nullable();
    $table->text('description')->nullable();
    $table->string('sport_type')->nullable();
    $table->string('region')->nullable();
    $table->timestamps();
});
````

---

## Models

### `App\Models\Team`

```php
class Team extends Model
{
    protected $fillable = [
        'name', 'logo', 'description', 'sport_type', 'region'
    ];

    public function players()
    {
        return $this->hasMany(Player::class);
    }
}
```

---

## Livewire Components

### `Teams/Index`

* Show all teams (table/grid).
* Search & filter by sport type or region.

### `Teams/Create`

* Form for adding new teams.
* Upload logo + input fields.

### `Teams/Edit`

* Edit existing team data.

### `Teams/Show`

* Display team profile.
* (Later can include list of players, stats, comparisons).

---

## Routes

```php
Route::middleware(['auth'])->group(function () {
    Route::get('/teams', \App\Http\Livewire\Teams\Index::class)->name('teams.index');
    Route::get('/teams/create', \App\Http\Livewire\Teams\Create::class)->name('teams.create');
    Route::get('/teams/{team}/edit', \App\Http\Livewire\Teams\Edit::class)->name('teams.edit');
    Route::get('/teams/{team}', \App\Http\Livewire\Teams\Show::class)->name('teams.show');
});
```

---

## Authorization

* Only **Admin/Manager roles** can create/edit/delete teams.
* Regular users can only view teams.

---

## Seeders

### Example Team Seeder

```php
Team::create([
    'name' => 'Kedah Hawks',
    'logo' => 'teams/kedah-hawks.png',
    'description' => 'A regional football team from Kedah.',
    'sport_type' => 'Football',
    'region' => 'Kedah'
]);
```

---

## Acceptance Criteria

* [ ] Admin can add, edit, and delete teams.
* [ ] Each team must have a unique name.
* [ ] Team profile page displays logo, description, sport type, and region.
* [ ] Search/filter works by sport type and region.

