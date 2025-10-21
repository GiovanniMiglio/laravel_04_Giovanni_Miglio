<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public $articoli = [
            [
                'id' => 1,
                'titolo' => 'Spider-Man: Eroe o Minaccia?',
                'sottotitolo' => 'Il Daily Bugle indaga',
                'contenuto' => 'Il vigilante mascherato è stato avvistato tra i grattacieli di Manhattan...',
                'autore' => 'J. Jonah Jameson',
            ],
            [
                'id' => 2,
                'titolo' => 'Green Goblin: Terrore sopra la città',
                'sottotitolo' => 'Attacco al ponte di Queens',
                'contenuto' => 'Testimoni riferiscono di un individuo su un aliante che ha lanciato bombe zucca contro i civili. La polizia è alla ricerca di indizi.',
                'autore' => 'Betty Brant',
            ],
            [
                'id' => 3,
                'titolo' => 'Oscorp: Esperimenti fuori controllo?',
                'sottotitolo' => 'Norman Osborn sotto accusa',
                'contenuto' => 'Fonti interne rivelano test genetici non autorizzati nei laboratori Oscorp. Il CEO nega ogni coinvolgimento.',
                'autore' => 'Redazione Scienza',
            ],
            [
                'id' => 4,
                'titolo' => 'Mary Jane Watson debutta a Broadway',
                'sottotitolo' => 'Una stella nasce nel cuore di New York',
                'contenuto' => 'La giovane attrice conquista il pubblico con una performance brillante. Intervista esclusiva nel prossimo numero.',
                'autore' => 'Robbie Robertson',
            ],
            [
                'id' => 5,
                'titolo' => 'Oscorp annuncia nuovo CEO',
                'sottotitolo' => 'Cambio ai vertici aziendali',
                'contenuto' => 'Dopo settimane di speculazioni, Oscorp ha ufficializzato il nome del nuovo CEO. La nomina segna una svolta nella strategia aziendale.',
                'autore' => 'Redazione Economia',
            ],
            [
                'id' => 6,
                'titolo' => 'Incendio misterioso a Queens',
                'sottotitolo' => 'Le autorità indagano',
                'contenuto' => 'Un incendio di origine sconosciuta ha colpito un magazzino nel Queens. Nessun ferito, ma molti interrogativi.',
                'autore' => 'Ben Urich',
            ],
            [
                'id' => 7,
                'titolo' => 'Intervista esclusiva con MJ Watson',
                'sottotitolo' => 'Dietro le quinte di Broadway',
                'contenuto' => 'Mary Jane racconta il suo debutto teatrale, le emozioni e i progetti futuri. Un ritratto sincero e appassionato.',
                'autore' => 'Liz Allan',
            ],
            [
                'id' => 8,
                'titolo' => 'J. Jonah Jameson attacca Spider-Man',
                'sottotitolo' => 'Editoriale infuocato',
                'contenuto' => 'Il direttore del Daily Bugle torna a puntare il dito contro Spider-Man, accusandolo di complicità con i criminali.',
                'autore' => 'J. Jonah Jameson',
            ],
        ];
        
    public function home()
    {
        return view('home');
    }
    
    public function articoli()
    {


        return view('articoli', ['articoli' => $this->articoli]);
    }
    
    public function contatti()
    {
        return view('contatti');
    }
    
    public function articolo($id)
    {
       
        
        $articolo = null;

        foreach ($this->articoli as $a) {
            if ($a['id'] == $id) {
                $articolo = $a;
                break;
            }
        }


        return view('articolo.articolo', ['articolo' => $articolo]);
    }
}