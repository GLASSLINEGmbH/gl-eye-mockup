<?php

declare(strict_types=1);

namespace Src\Domain\Catalog\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\Catalog\Entities\Attribute;
use Src\Domain\Catalog\Repositories\AttributeRepositoryInterface;

class UpdateAttributeTranslationsSeeder extends Seeder
{
    private const ATTRIBUTE_TRANSLATIONS = [
        'delivery_length' => [
            'de' => 'Lieferlänge',
            'en' => 'Delivery Length',
            'cs' => 'Dodací délka',
            'fr' => 'Longueur de livraison',
            'it' => 'Lunghezza di consegna',
            'ka' => 'მიწოდების სიგრძე',
            'ro' => 'Lungime livrare',
            'bg' => 'Дължина на доставка',
            'pl' => 'Długość dostawy',
            'ru' => 'Длина поставки',
        ],
        'surface_finish' => [
            'de' => 'Oberfläche',
            'en' => 'Surface Finish',
            'cs' => 'Povrchová úprava',
            'fr' => 'Finition de surface',
            'it' => 'Finitura superficiale',
            'ka' => 'ზედაპირის დამუშავება',
            'ro' => 'Finisaj suprafață',
            'bg' => 'Повърхностна обработка',
            'pl' => 'Wykończenie powierzchni',
            'ru' => 'Отделка поверхности',
        ],
        'profile_type' => [
            'de' => 'Profiltyp',
            'en' => 'Profile Type',
            'cs' => 'Typ profilu',
            'fr' => 'Type de profil',
            'it' => 'Tipo di profilo',
            'ka' => 'პროფილის ტიპი',
            'ro' => 'Tip profil',
            'bg' => 'Тип profil',
            'pl' => 'Typ profilu',
            'ru' => 'Тип профиля',
        ],
        'glass_thickness' => [
            'de' => 'Glasstärke',
            'en' => 'Glass Thickness',
            'cs' => 'Tloušťka skla',
            'fr' => 'Épaisseur du verre',
            'it' => 'Spessore vetro',
            'ka' => 'შუშის სისქე',
            'ro' => 'Grosime sticlă',
            'bg' => 'Дебелина на стъклото',
            'pl' => 'Grubość szkła',
            'ru' => 'Толщина стекла',
        ],
        'material' => [
            'de' => 'Material',
            'en' => 'Material',
            'cs' => 'Materiál',
            'fr' => 'Matériau',
            'it' => 'Materiale',
            'ka' => 'მასალა',
            'ro' => 'Material',
            'bg' => 'Материал',
            'pl' => 'Materiał',
            'ru' => 'Материал',
        ],
        'mounting' => [
            'de' => 'Montage',
            'en' => 'Mounting',
            'cs' => 'Montáž',
            'fr' => 'Montage',
            'it' => 'Montaggio',
            'ka' => 'მონტაჟი',
            'ro' => 'Montaj',
            'bg' => 'Монтаж',
            'pl' => 'Montaż',
            'ru' => 'Монтаж',
        ],
        'height' => [
            'de' => 'Höhe',
            'en' => 'Height',
            'cs' => 'Výška',
            'fr' => 'Hauteur',
            'it' => 'Altezza',
            'ka' => 'სიმაღლე',
            'ro' => 'Înălțime',
            'bg' => 'Височина',
            'pl' => 'Wysokość',
            'ru' => 'Высота',
        ],
        'width' => [
            'de' => 'Breite',
            'en' => 'Width',
            'cs' => 'Šířka',
            'fr' => 'Largeur',
            'it' => 'Larghezza',
            'ka' => 'სიგანე',
            'ro' => 'Lățime',
            'bg' => 'Ширина',
            'pl' => 'Szerokość',
            'ru' => 'Ширина',
        ],
        'depth' => [
            'de' => 'Tiefe',
            'en' => 'Depth',
            'cs' => 'Hloubka',
            'fr' => 'Profondeur',
            'it' => 'Profondità',
            'ka' => 'სიღრმე',
            'ro' => 'Adâncime',
            'bg' => 'Дълбочина',
            'pl' => 'Głębokość',
            'ru' => 'Глубина',
        ],
        'diameter' => [
            'de' => 'Durchmesser',
            'en' => 'Diameter',
            'cs' => 'Průměr',
            'fr' => 'Diamètre',
            'it' => 'Diametro',
            'ka' => 'დიამეტრი',
            'ro' => 'Diametru',
            'bg' => 'Диаметър',
            'pl' => 'Średnica',
            'ru' => 'Диаметр',
        ],
        'connection' => [
            'de' => 'Anbindung',
            'en' => 'Connection',
            'cs' => 'Připojení',
            'fr' => 'Connexion',
            'it' => 'Connessione',
            'ka' => 'კავშირი',
            'ro' => 'Conexiune',
            'bg' => 'Връзка',
            'pl' => 'Połączenie',
            'ru' => 'Соединение',
        ],
        'connection_type' => [
            'de' => 'Anbindung',
            'en' => 'Connection Type',
            'cs' => 'Typ připojení',
            'fr' => 'Type de connexion',
            'it' => 'Tipo di connessione',
            'ka' => 'კავშირის ტიპი',
            'ro' => 'Tip conexiune',
            'bg' => 'Тип връзка',
            'pl' => 'Typ połączenia',
            'ru' => 'Тип соединения',
        ],
        'flange' => [
            'de' => 'Blende', 'en' => 'Flange', 'cs' => 'Příruba', 'fr' => 'Bride', 'it' => 'Flangia', 'ka' => 'ფლანგა', 'ro' => 'Flanșă', 'bg' => 'Фланец', 'pl' => 'Kołnierz', 'ru' => 'Фланец',
        ],
        'glass_gap' => [
            'de' => 'Glasfuge', 'en' => 'Glass Gap', 'cs' => 'Skleněná mezera', 'fr' => 'Espace vitré', 'it' => 'Fuga vetro', 'ka' => 'შუშის უფსკრული', 'ro' => 'Rost sticlă', 'bg' => 'Стъклена фуга', 'pl' => 'Szczelina szklana', 'ru' => 'Зазор стекла',
        ],
        'glass_overhang' => [
            'de' => 'Glasüberstand', 'en' => 'Glass Overhang', 'cs' => 'Přesah skla', 'fr' => 'Débord de verre', 'it' => 'Sporgenza vetro', 'ka' => 'შუშის გადახურვა', 'ro' => 'Consolă sticlă', 'bg' => 'Стъклен надвес', 'pl' => 'Nawis szkła', 'ru' => 'Свес стекла',
        ],
        'middle_post' => [
            'de' => 'Mittelpfosten', 'en' => 'Middle Post', 'cs' => 'Středový sloupek', 'fr' => 'Poteau central', 'it' => 'Montante centrale', 'ka' => 'შუა ბოძი', 'ro' => 'Stâlp mijloc', 'bg' => 'Среден стълб', 'pl' => 'Słupek środkowy', 'ru' => 'Средняя стойка',
        ],
        'angle' => [
            'de' => 'Winkel', 'en' => 'Angle', 'cs' => 'Úhel', 'fr' => 'Angle', 'it' => 'Angolo', 'ka' => 'კუთხე', 'ro' => 'Unghi', 'bg' => 'Ъгъл', 'pl' => 'Kąt', 'ru' => 'Угол',
        ],
        'quantity' => [
            'de' => 'Menge', 'en' => 'Quantity', 'cs' => 'Množství', 'fr' => 'Quantité', 'it' => 'Quantità', 'ka' => 'რაოდენობა', 'ro' => 'Cantitate', 'bg' => 'Количество', 'pl' => 'Ilość', 'ru' => 'Количество',
        ],
        'delivery_quantity' => [
            'de' => 'Liefermenge', 'en' => 'Delivery Quantity', 'cs' => 'Dodací množství', 'fr' => 'Quantité de livraison', 'it' => 'Quantità di consegna', 'ka' => 'მიწოდების რაოდენობა', 'ro' => 'Cantitate livrare', 'bg' => 'Количество на доставка', 'pl' => 'Ilość dostawy', 'ru' => 'Количество поставки',
        ],
        'dimensions' => [
            'de' => 'Abmessungen', 'en' => 'Dimensions', 'cs' => 'Rozměry', 'fr' => 'Dimensions', 'it' => 'Dimensioni', 'ka' => 'ზომები', 'ro' => 'Dimensiuni', 'bg' => 'Размери', 'pl' => 'Wymiary', 'ru' => 'Размеры',
        ],
    ];

    public function run(): void
    {
        $repo = app(AttributeRepositoryInterface::class);
        $attributes = Attribute::all();
        $count = 0;

        foreach ($attributes as $attribute) {
            $code = $attribute->code;
            if (isset(self::ATTRIBUTE_TRANSLATIONS[$code])) {
                $translations = [];
                $map = self::ATTRIBUTE_TRANSLATIONS[$code];
                foreach ($map as $locale => $name) {
                    $translations[$locale] = ['name' => $name];
                }

                $repo->updateTranslations($attribute->id, $translations);
                $this->command?->info("Updated translations for attribute: {$code}");
                $count++;
            }
        }

        $this->command?->info("Updated {$count} attributes.");
    }
}
