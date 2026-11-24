<?php

namespace App\Filament\Components;

use Filament\Forms\Components\Field;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\HtmlString;

class IconPicker extends Field
{
    protected string $view = 'filament.forms.components.icon-picker';

    protected ?array $customCatalog = null;
    protected bool $isClearable = true;
    protected bool $allowCustomInput = true;

    /**
     * Category definitions with corresponding visual icon indicators.
     */
    public static function getCategoryIcons(): array
    {
        return [
            'All' => 'fa-solid fa-shapes',
            'Fire & Safety' => 'fa-solid fa-fire-extinguisher',
            'Fabrication & Machinery' => 'fa-solid fa-gears',
            'Doors & Access' => 'fa-solid fa-door-open',
            'Tanks & Piping' => 'fa-solid fa-database',
            'Quality & Standards' => 'fa-solid fa-certificate',
            'Global & Logistics' => 'fa-solid fa-earth-americas',
            'Communication & UI' => 'fa-solid fa-phone',
        ];
    }

    /**
     * Curated catalog of FontAwesome icons tailored for precision engineering,
     * fire protection, rolling shutters, doors, pressure vessels, and corporate UI.
     */
    public static function getDefaultCatalog(): array
    {
        return [
            // --- Fire Protection & Emergency Safety ---
            ['class' => 'fa-solid fa-fire-extinguisher', 'name' => 'Fire Extinguisher', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire extinguisher hydrant safety suppression flame cylinder'],
            ['class' => 'fa-solid fa-fire', 'name' => 'Fire Flame', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire flame heat burner emergency burn'],
            ['class' => 'fa-solid fa-fire-flame-curved', 'name' => 'Curved Fire Flame', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire curved flame burn emergency heat'],
            ['class' => 'fa-solid fa-fire-burner', 'name' => 'Fire Burner', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire burner furnace industrial heat gas'],
            ['class' => 'fa-solid fa-fire-shield', 'name' => 'Fire Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire shield rated protection resistance barrier'],
            ['class' => 'fa-solid fa-shield-halved', 'name' => 'Shield Halved', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'shield security protection compliance safety verified'],
            ['class' => 'fa-solid fa-shield', 'name' => 'Solid Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'shield armor defense security safety'],
            ['class' => 'fa-solid fa-shield-virus', 'name' => 'Cleanroom Barrier Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'cleanroom virus hygiene smoke seal barrier protection'],
            ['class' => 'fa-solid fa-bell', 'name' => 'Alarm Bell', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'bell alarm alert warning sensor sprinkler'],
            ['class' => 'fa-solid fa-triangle-exclamation', 'name' => 'Warning Alert', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'warning caution hazard alert emergency danger'],
            ['class' => 'fa-solid fa-radiation', 'name' => 'Radiation Safety', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'radiation hazard industrial nuclear safety'],
            ['class' => 'fa-solid fa-biohazard', 'name' => 'Biohazard Defense', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'biohazard safety chemical risk protection'],
            ['class' => 'fa-solid fa-skull-crossbones', 'name' => 'Chemical Hazard', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'hazard danger toxic chemical warning'],
            ['class' => 'fa-solid fa-fire-extinguisher', 'name' => 'Fire Extinguisher', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire extinguisher hydrant safety suppression flame cylinder emergency'],
            ['class' => 'fa-solid fa-fire', 'name' => 'Fire Flame', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire flame heat burner emergency burn hazard'],
            ['class' => 'fa-solid fa-fire-flame-curved', 'name' => 'Curved Fire Flame', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire curved flame burn emergency heat danger'],
            ['class' => 'fa-solid fa-fire-burner', 'name' => 'Fire Burner', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire burner furnace industrial heat gas combustion'],
            ['class' => 'fa-solid fa-fire-shield', 'name' => 'Fire Rated Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'fire shield rated protection resistance barrier 120 240 mins'],
            ['class' => 'fa-solid fa-shield-halved', 'name' => 'Shield Halved', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'shield security protection compliance safety verified quality'],
            ['class' => 'fa-solid fa-shield', 'name' => 'Solid Armor Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'shield armor defense security safety structural'],
            ['class' => 'fa-solid fa-shield-virus', 'name' => 'Cleanroom Barrier Shield', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'cleanroom virus hygiene smoke seal barrier protection contamination'],
            ['class' => 'fa-solid fa-bell', 'name' => 'Alarm Sensor Bell', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'bell alarm alert warning sensor sprinkler detection siren'],
            ['class' => 'fa-solid fa-triangle-exclamation', 'name' => 'Hazard Warning', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'warning caution hazard alert emergency danger attention'],
            ['class' => 'fa-solid fa-radiation', 'name' => 'Radiation Safety', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'radiation hazard industrial nuclear safety containment'],
            ['class' => 'fa-solid fa-biohazard', 'name' => 'Biohazard Defense', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'biohazard safety chemical risk protection quarantine'],
            ['class' => 'fa-solid fa-skull-crossbones', 'name' => 'Chemical Danger', 'category' => 'Fire & Safety', 'style' => 'solid', 'keywords' => 'hazard danger toxic chemical warning poison'],

            // --- Industrial Fabrication, CNC & Machinery ---
            ['class' => 'fa-solid fa-gears', 'name' => 'Gears Mechanism', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gears machinery engineering transmission mechanics precision'],
            ['class' => 'fa-solid fa-gear', 'name' => 'Cog Gear', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gear setting cog mechanics automation machine'],
            ['class' => 'fa-solid fa-industry', 'name' => 'Industrial Plant', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'industry factory plant manufacturing works production facility'],
            ['class' => 'fa-solid fa-screwdriver-wrench', 'name' => 'Screwdriver & Wrench', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'screwdriver wrench tools maintenance repair assembly service'],
            ['class' => 'fa-solid fa-wrench', 'name' => 'Wrench Spanner', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'wrench spanner tool fix weld assembly tightening'],
            ['class' => 'fa-solid fa-hammer', 'name' => 'Hammer', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'hammer forge heavy engineering steel fabrication'],
            ['class' => 'fa-solid fa-toolbox', 'name' => 'Toolbox', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'toolbox kit equipment tools engineering maintenance'],
            ['class' => 'fa-solid fa-microchip', 'name' => 'Microchip CNC Logic', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'microchip cnc electronics automation laser programmable control'],
            ['class' => 'fa-solid fa-atom', 'name' => 'Atomic Metallurgy', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'atom physics metallurgy science material chemical'],
            ['class' => 'fa-solid fa-flask', 'name' => 'Chemical Flask', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'flask chemical test laboratory process vessel solution'],
            ['class' => 'fa-solid fa-droplet', 'name' => 'Liquid Droplet', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'droplet fluid oil hydraulic water lubrication sprinkler'],
            ['class' => 'fa-solid fa-droplet-slash', 'name' => 'Leak Proof / Hydro Tested', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'hydrostatic leakproof seal waterproof testing dry pressure'],
            ['class' => 'fa-solid fa-temperature-arrow-up', 'name' => 'Thermal Sensor', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'temperature heat thermal sensor thermostat bulb furnace'],
            ['class' => 'fa-solid fa-gauge-high', 'name' => 'High Pressure Gauge', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gauge pressure measurement dial meter bar psi test'],
            ['class' => 'fa-solid fa-gauge', 'name' => 'Standard Gauge', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gauge speed dial instrumentation indicator meter'],
            ['class' => 'fa-solid fa-weight-hanging', 'name' => 'Tonnage Weight Load', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'weight load capacity heavy tensile press brake tonnage'],
            ['class' => 'fa-solid fa-bolt', 'name' => 'Electric Bolt Power', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'bolt electric energy voltage motorized power drive'],
            ['class' => 'fa-solid fa-wind', 'name' => 'Pneumatic / Airflow', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'wind pneumatic ventilation airflow duct ducting velocity'],
            ['class' => 'fa-solid fa-snowflake', 'name' => 'Thermal Dust Barrier', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'cold refrigeration thermal insulated cleanroom dust seal'],
            ['class' => 'fa-solid fa-gears', 'name' => 'Gears Mechanism', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gears machinery engineering transmission mechanics precision components'],
            ['class' => 'fa-solid fa-gear', 'name' => 'Cog Gear', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gear setting cog mechanics automation machine configuration'],
            ['class' => 'fa-solid fa-industry', 'name' => 'Industrial Plant', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'industry factory plant manufacturing works production facility indore'],
            ['class' => 'fa-solid fa-screwdriver-wrench', 'name' => 'Screwdriver & Wrench', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'screwdriver wrench tools maintenance repair assembly service hardware'],
            ['class' => 'fa-solid fa-wrench', 'name' => 'Wrench Spanner', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'wrench spanner tool fix weld assembly tightening maintenance'],
            ['class' => 'fa-solid fa-hammer', 'name' => 'Forge Hammer', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'hammer forge heavy engineering steel fabrication tooling'],
            ['class' => 'fa-solid fa-toolbox', 'name' => 'Toolbox Kit', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'toolbox kit equipment tools engineering maintenance kit'],
            ['class' => 'fa-solid fa-microchip', 'name' => 'Microchip CNC Logic', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'microchip cnc electronics automation laser programmable control technology'],
            ['class' => 'fa-solid fa-atom', 'name' => 'Atomic Metallurgy', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'atom physics metallurgy science material chemical alloy structure'],
            ['class' => 'fa-solid fa-flask', 'name' => 'Chemical Flask', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'flask chemical test laboratory process vessel solution treatment acid'],
            ['class' => 'fa-solid fa-droplet', 'name' => 'Liquid Droplet', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'droplet fluid oil hydraulic water lubrication sprinkler k-factor'],
            ['class' => 'fa-solid fa-droplet-slash', 'name' => 'Hydro-Tested Leakproof', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'hydrostatic leakproof seal waterproof testing dry pressure 21 bar'],
            ['class' => 'fa-solid fa-temperature-arrow-up', 'name' => 'Thermal Sensor', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'temperature heat thermal sensor thermostat bulb furnace quartzoid'],
            ['class' => 'fa-solid fa-gauge-high', 'name' => 'High Pressure Gauge', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gauge pressure measurement dial meter bar psi test hydro'],
            ['class' => 'fa-solid fa-gauge', 'name' => 'Standard Gauge', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'gauge speed dial instrumentation indicator meter velocity'],
            ['class' => 'fa-solid fa-weight-hanging', 'name' => 'Tonnage Weight Load', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'weight load capacity heavy tensile press brake tonnage 400 ton'],
            ['class' => 'fa-solid fa-bolt', 'name' => 'Electric Motor Drive', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'bolt electric energy voltage motorized power drive motorized shutter'],
            ['class' => 'fa-solid fa-wind', 'name' => 'Pneumatic / Airflow', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'wind pneumatic ventilation airflow duct ducting velocity wind-resistant'],
            ['class' => 'fa-solid fa-snowflake', 'name' => 'Thermal Dust Barrier', 'category' => 'Fabrication & Machinery', 'style' => 'solid', 'keywords' => 'cold refrigeration thermal insulated cleanroom dust seal thermal'],

            // --- Industrial Doors, Access & Warehousing ---
            ['class' => 'fa-solid fa-warehouse', 'name' => 'Warehouse Facility', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'warehouse rolling shutter industrial shed factory storage garage'],
            ['class' => 'fa-solid fa-door-open', 'name' => 'Door Open', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'door open fire rated cleanroom entrance access exit'],
            ['class' => 'fa-solid fa-door-closed', 'name' => 'Door Closed', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'door closed locked fire barrier seal compartment'],
            ['class' => 'fa-solid fa-building', 'name' => 'Commercial Building', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'building architecture commercial infrastructure enterprise'],
            ['class' => 'fa-solid fa-lock', 'name' => 'Security Lock', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'lock secure panic hardware interlock cam deadbolt'],
            ['class' => 'fa-solid fa-unlock', 'name' => 'Unlocked Access', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'unlock access emergency exit release entry'],
            ['class' => 'fa-solid fa-key', 'name' => 'Master Key System', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'key master lock override secure access cam shaft'],
            ['class' => 'fa-solid fa-eye', 'name' => 'Vision Glass / Visibility', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'eye visibility transparent inspection vision panel double glazing'],
            ['class' => 'fa-solid fa-arrows-rotate', 'name' => 'Self Realigning Curtain', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'realigning rotate cycle reset curtain flexible shutter'],
            ['class' => 'fa-solid fa-arrow-down', 'name' => 'Drop Seal Mechanism', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'arrow down bottom drop seal threshold acoustic smoke'],
            ['class' => 'fa-solid fa-arrows-up-down', 'name' => 'Vertical Lift Action', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'vertical lift rolling sliding motorized traverse'],
            ['class' => 'fa-solid fa-warehouse', 'name' => 'Warehouse Facility', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'warehouse rolling shutter industrial shed factory storage garage logistics'],
            ['class' => 'fa-solid fa-door-open', 'name' => 'Door Open Entrance', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'door open fire rated cleanroom entrance access exit emergency'],
            ['class' => 'fa-solid fa-door-closed', 'name' => 'Door Closed Compartment', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'door closed locked fire barrier seal compartment duct shaft'],
            ['class' => 'fa-solid fa-building', 'name' => 'Commercial Building', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'building architecture commercial infrastructure enterprise facility'],
            ['class' => 'fa-solid fa-lock', 'name' => 'Panic Hardware Lock', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'lock secure panic hardware interlock cam deadbolt master key'],
            ['class' => 'fa-solid fa-unlock', 'name' => 'Emergency Egress Unlock', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'unlock access emergency exit release entry push bar'],
            ['class' => 'fa-solid fa-key', 'name' => 'Master Key System', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'key master lock override secure access cam shaft duct access'],
            ['class' => 'fa-solid fa-eye', 'name' => 'Panoramic Vision Panel', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'eye visibility transparent inspection vision panel double glazing rapid door'],
            ['class' => 'fa-solid fa-arrows-rotate', 'name' => 'Self Realigning Curtain', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'realigning rotate cycle reset curtain flexible shutter velocity repair'],
            ['class' => 'fa-solid fa-arrow-down', 'name' => 'Automatic Drop Seal', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'arrow down bottom drop seal threshold acoustic smoke cleanroom'],
            ['class' => 'fa-solid fa-arrows-up-down', 'name' => 'Vertical Lift Movement', 'category' => 'Doors & Access', 'style' => 'solid', 'keywords' => 'vertical lift rolling sliding motorized traverse sectional shutter'],

            // --- Tanks, Pressure Vessels, Piping & Hardware ---
            ['class' => 'fa-solid fa-database', 'name' => 'Process Storage Tank', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'tank vessel storage cylinder pressure asme ms ss process'],
            ['class' => 'fa-solid fa-network-wired', 'name' => 'Piping Spool Network', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'pipe pipeline network spool ring main header distribution'],
            ['class' => 'fa-solid fa-diagram-project', 'name' => 'System Flow Diagram', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'flow layout schematic spool engineering isometric diagram'],
            ['class' => 'fa-solid fa-box-archive', 'name' => 'Hose & Equipment Cabinet', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'box archive cabinet enclosure storage hydrant hose'],
            ['class' => 'fa-solid fa-cubes-stacked', 'name' => 'Stacked Process Banks', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'cubes manifold gas bank lot skid assembly storage'],
            ['class' => 'fa-solid fa-cubes', 'name' => 'Structural Modules', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'cubes structural modular blocks infill core material'],
            ['class' => 'fa-solid fa-vector-square', 'name' => 'Custom CAD Dimensions', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'dimensions drafting cad vector plate cut fabrication profile'],
            ['class' => 'fa-solid fa-database', 'name' => 'Process Storage Tank', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'tank vessel storage cylinder pressure asme ms ss process stainless mild steel'],
            ['class' => 'fa-solid fa-network-wired', 'name' => 'Piping Spool Network', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'pipe pipeline network spool ring main header distribution shop fabrication'],
            ['class' => 'fa-solid fa-diagram-project', 'name' => 'System Flow Diagram', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'flow layout schematic spool engineering isometric diagram mep'],
            ['class' => 'fa-solid fa-box-archive', 'name' => 'Weatherproof Cabinet', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'box archive cabinet enclosure storage hydrant hose reel cabinet'],
            ['class' => 'fa-solid fa-cubes-stacked', 'name' => 'Gas Bank LOT Skid', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'cubes manifold gas bank lot skid assembly storage clean agent cylinder'],
            ['class' => 'fa-solid fa-cubes', 'name' => 'Structural Rockwool Infill', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'cubes structural modular blocks infill core material insulation'],
            ['class' => 'fa-solid fa-vector-square', 'name' => 'Custom CAD Profiles', 'category' => 'Tanks & Piping', 'style' => 'solid', 'keywords' => 'dimensions drafting cad vector plate cut fabrication profile laser'],

            // --- Quality, Standards, ISO & Testing ---
            ['class' => 'fa-solid fa-circle-check', 'name' => 'Circle Check QA Passed', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'check verify passed approved qa qc inspect non destructive'],
            ['class' => 'fa-solid fa-check', 'name' => 'Checkmark', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'check tick ok verified done complete standard'],
            ['class' => 'fa-solid fa-certificate', 'name' => 'Accredited Certificate', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'certificate iso 9001 bis ul nfpa cbri compliance accredited'],
            ['class' => 'fa-solid fa-award', 'name' => 'Excellence Award', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'award badge achievement benchmark premier standard milestone'],
            ['class' => 'fa-solid fa-clock-rotate-left', 'name' => 'Years of Heritage', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'clock time history years experience durability longevity'],
            ['class' => 'fa-solid fa-file-contract', 'name' => 'ASME Technical Standard', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'document contract spec standard audit mtr asme bis'],
            ['class' => 'fa-solid fa-camera-rotate', 'name' => 'NDE Radiography Inspection', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'radiography x-ray inspection weld ndt test examination'],
            ['class' => 'fa-solid fa-magnifying-glass', 'name' => 'Quality Inspection', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'search inspection magnifying audit micrometer precision test'],
            ['class' => 'fa-solid fa-circle-check', 'name' => 'Circle Check QA Passed', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'check verify passed approved qa qc inspect non destructive 100%'],
            ['class' => 'fa-solid fa-check', 'name' => 'Standard Checkmark', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'check tick ok verified done complete standard pass audit'],
            ['class' => 'fa-solid fa-certificate', 'name' => 'Accredited Certificate', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'certificate iso 9001 bis ul nfpa cbri compliance accredited standard'],
            ['class' => 'fa-solid fa-award', 'name' => 'Engineering Excellence', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'award badge achievement benchmark premier standard milestone honor'],
            ['class' => 'fa-solid fa-clock-rotate-left', 'name' => '25+ Years of Heritage', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'clock time history years experience durability longevity reliability'],
            ['class' => 'fa-solid fa-file-contract', 'name' => 'ASME / BIS Standards', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'document contract spec standard audit mtr asme bis compliance cert'],
            ['class' => 'fa-solid fa-camera-rotate', 'name' => 'Radiographic NDT Audit', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'radiography x-ray inspection weld ndt test examination non-destructive'],
            ['class' => 'fa-solid fa-magnifying-glass', 'name' => 'Micrometer Inspection', 'category' => 'Quality & Standards', 'style' => 'solid', 'keywords' => 'search inspection magnifying audit micrometer precision test caliper'],

            // --- Global Logistics, Clients & Communication ---
            ['class' => 'fa-solid fa-earth-americas', 'name' => 'Export Regions Globe', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'earth globe worldwide export international logistics market'],
            ['class' => 'fa-solid fa-globe', 'name' => 'Worldwide Network', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'globe web internet international overseas export'],
            ['class' => 'fa-solid fa-truck-fast', 'name' => 'Turnkey Dispatch Delivery', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'truck transport shipping logistics dispatch freight delivery'],
            ['class' => 'fa-solid fa-boxes-stacked', 'name' => 'Export Packaging', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'boxes pallet packing export crate cargo inventory'],
            ['class' => 'fa-solid fa-phone', 'name' => 'Engineering Desk Phone', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'phone call contact support consultation desk'],
            ['class' => 'fa-solid fa-envelope', 'name' => 'Email Inquiry', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'email mail message rfq inquiry proposal quote'],
            ['class' => 'fa-solid fa-paper-plane', 'name' => 'Submit RFQ Proposal', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'send submit telegram dispatch rfq quote request'],
            ['class' => 'fa-brands fa-whatsapp', 'name' => 'WhatsApp Desk', 'category' => 'Communication & UI', 'style' => 'brands', 'keywords' => 'whatsapp chat message mobile instant rfq quote'],
            ['class' => 'fa-solid fa-location-dot', 'name' => 'Factory Location', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'location pin map address indore madhya pradesh works facility'],
            ['class' => 'fa-solid fa-chart-line', 'name' => 'Growth & Performance', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'chart performance statistics growth metrics production'],
            ['class' => 'fa-solid fa-users', 'name' => 'Engineering Workforce', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'users team staff workforce certified welders engineers'],
            ['class' => 'fa-solid fa-handshake', 'name' => 'Client Partnership', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'handshake partnership trusted deal client agreement'],
            ['class' => 'fa-regular fa-circle-check', 'name' => 'Regular Circle Check', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'check circle regular outline verified passed'],
            ['class' => 'fa-regular fa-clock', 'name' => 'Regular Clock', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'clock time turnaround schedule regular outline'],
            ['class' => 'fa-regular fa-file-lines', 'name' => 'Regular Spec Sheet', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'document spec datasheet drawing contract outline'],
            ['class' => 'fa-solid fa-earth-americas', 'name' => 'Export Regions Globe', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'earth globe worldwide export international logistics market 30+ regions'],
            ['class' => 'fa-solid fa-globe', 'name' => 'Worldwide Infrastructure', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'globe web internet international overseas export turnkey'],
            ['class' => 'fa-solid fa-truck-fast', 'name' => 'Turnkey Fleet Delivery', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'truck transport shipping logistics dispatch freight delivery fleet on-time'],
            ['class' => 'fa-solid fa-boxes-stacked', 'name' => 'Industrial Sea Packaging', 'category' => 'Global & Logistics', 'style' => 'solid', 'keywords' => 'boxes pallet packing export crate cargo inventory sea-worthy'],
            ['class' => 'fa-solid fa-phone', 'name' => 'Engineering Hotline', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'phone call contact support consultation desk telephone hotline'],
            ['class' => 'fa-solid fa-envelope', 'name' => 'RFQ Email Inquiry', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'email mail message rfq inquiry proposal quote inbox tender'],
            ['class' => 'fa-solid fa-paper-plane', 'name' => 'Submit Proposal', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'send submit telegram dispatch rfq quote request proposal fast'],
            ['class' => 'fa-brands fa-whatsapp', 'name' => 'Direct WhatsApp Desk', 'category' => 'Communication & UI', 'style' => 'brands', 'keywords' => 'whatsapp chat message mobile instant rfq quote direct engineering'],
            ['class' => 'fa-solid fa-location-dot', 'name' => 'Indore Facility Location', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'location pin map address indore madhya pradesh works facility plant'],
            ['class' => 'fa-solid fa-chart-line', 'name' => 'Production Metrics', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'chart performance statistics growth metrics production efficiency'],
            ['class' => 'fa-solid fa-users', 'name' => 'Certified Workforce', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'users team staff workforce certified welders engineers professionals'],
            ['class' => 'fa-solid fa-handshake', 'name' => 'Enterprise Partnership', 'category' => 'Communication & UI', 'style' => 'solid', 'keywords' => 'handshake partnership trusted deal client agreement long-term contract'],

            // --- Regular Style Icons ---
            ['class' => 'fa-regular fa-circle-check', 'name' => 'Regular Circle Check', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'check circle regular outline verified passed audit'],
            ['class' => 'fa-regular fa-clock', 'name' => 'Regular Clock', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'clock time turnaround schedule regular outline lead time'],
            ['class' => 'fa-regular fa-file-lines', 'name' => 'Technical Data Sheet', 'category' => 'Quality & Standards', 'style' => 'regular', 'keywords' => 'document spec datasheet drawing contract outline drawing blueprint'],
            ['class' => 'fa-regular fa-bell', 'name' => 'Regular Bell Alert', 'category' => 'Fire & Safety', 'style' => 'regular', 'keywords' => 'bell regular outline alert sensor alarm notification'],
            ['class' => 'fa-regular fa-building', 'name' => 'Regular Facility', 'category' => 'Doors & Access', 'style' => 'regular', 'keywords' => 'building commercial regular outline architecture plant'],
            ['class' => 'fa-regular fa-envelope', 'name' => 'Regular Mail Envelope', 'category' => 'Communication & UI', 'style' => 'regular', 'keywords' => 'envelope mail regular outline letter inquiry contact'],
            ['class' => 'fa-regular fa-handshake', 'name' => 'Regular Partnership', 'category' => 'Communication & UI', 'style' => 'regular', 'keywords' => 'handshake regular outline partner agreement trust client'],
            ['class' => 'fa-regular fa-eye', 'name' => 'Regular Vision Panel', 'category' => 'Doors & Access', 'style' => 'regular', 'keywords' => 'eye regular outline vision glass window panel view'],
        ];
    }

    public function catalog(array $catalog): static
    {
        $this->customCatalog = $catalog;
        return $this;
    }

    public function getCatalog(): array
    {
        return $this->customCatalog ?? static::getDefaultCatalog();
    }

    public function clearable(bool $clearable = true): static
    {
        $this->isClearable = $clearable;
        return $this;
    }

    public function isClearable(): bool
    {
        return $this->isClearable;
    }

    public function allowCustom(bool $allow = true): static
    {
        $this->allowCustomInput = $allow;
        return $this;
    }

    public function canAllowCustom(): bool
    {
        return $this->allowCustomInput;
    }

    /**
     * Reusable visual table column for Filament resources.
     * Premium reusable visual table column for Filament resources.
     */
    public static function tableColumn(string $name = 'icon', string $label = 'Icon'): TextColumn
    {
        return TextColumn::make($name)
            ->label($label)
            ->html()
            ->formatStateUsing(function (?string $state): HtmlString {
                if (empty($state)) {
                    return new HtmlString('<span class="text-xs text-slate-400 italic font-mono">—</span>');
                    return new HtmlString('<span class="text-xs text-gray-400 dark:text-gray-600 font-mono italic">—</span>');
                }

                $escaped = e($state);
                return new HtmlString(
                    '<span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-mono font-semibold">' .
                    '<i class="' . $escaped . ' text-teal-600 dark:text-teal-400 text-sm"></i> ' .
                    '<span class="truncate max-w-[140px]">' . $escaped . '</span>' .
                    '<span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-gray-50 dark:bg-gray-800/80 text-gray-800 dark:text-gray-200 border border-gray-200/80 dark:border-gray-700/80 shadow-2xs text-xs font-mono font-medium transition hover:border-teal-500/50">' .
                    '<span class="w-5 h-5 rounded-md flex items-center justify-center bg-teal-500/10 text-teal-600 dark:text-teal-400 shrink-0"><i class="' . $escaped . ' text-xs"></i></span>' .
                    '<span class="truncate max-w-[150px] font-semibold">' . $escaped . '</span>' .
                    '</span>'
                );
            });
    }
}
