<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CesarController extends Controller
{
    /**
     * Fonction principale du chiffre de César
     * y = cesar(x, k)
     *
     * Pour chaque lettre de x :
     *   - On calcule sa position dans l'alphabet (A=0, B=1, ..., Z=25)
     *   - On ajoute le décalage k
     *   - On applique modulo 26 pour rester dans l'alphabet
     *   - Le +26 avant le modulo gère le cas où k est négatif
     *
     * @param string $x  Le texte en clair
     * @param int    $k  Le décalage (positif = avant, négatif = arrière)
     * @return string    Le texte chiffré
     */
    private function cesar(string $x, int $k): string
    {
        $resultat = '';
        $x = strtoupper($x); // On travaille toujours en majuscules

        for ($i = 0; $i < strlen($x); $i++) {
            $char = $x[$i];

            if (ctype_alpha($char)) {
                // Position de la lettre dans l'alphabet : A=0, B=1, ..., Z=25
                $position = ord($char) - ord('A');

                // Décalage + modulo 26 (le +26 gère les décalages négatifs)
                $nouvellePosition = (($position + $k) % 26 + 26) % 26;

                // On reconvertit en lettre
                $resultat .= chr($nouvellePosition + ord('A'));
            } else {
                // Les espaces, chiffres, etc. sont conservés tels quels
                $resultat .= $char;
            }
        }

        return $resultat;
    }

    /**
     * Affiche la page principale avec les 3 onglets
     */
    public function index()
    {
        return view('cesar.index');
    }

    /**
     * Traite l'encryptage (Onglet 1)
     * Reçoit le texte clair et k, retourne le texte chiffré
     */
    public function encrypt(Request $request)
    {
        $request->validate([
            'texte_clair' => 'required|string|max:500',
            'k_encrypt'   => 'required|integer',
        ]);

        $x = $request->input('texte_clair');
        $k = (int) $request->input('k_encrypt');

        // Application de y = cesar(x, k)
        $y = $this->cesar($x, $k);

        return view('cesar.index', [
            'activeTab'     => 'encrypt',
            'texte_clair'   => strtoupper($x),
            'k_encrypt'     => $k,
            'texte_chiffre' => $y,
        ]);
    }

    /**
     * Traite le désencryptage (Onglet 2)
     * Reçoit le texte chiffré et k, retourne le texte en clair
     * x = cesar^-1(y, k) = cesar(y, -k)
     */
    public function decrypt(Request $request)
    {
        $request->validate([
            'texte_chiffre_input' => 'required|string|max:500',
            'k_decrypt'           => 'required|integer',
        ]);

        $y = $request->input('texte_chiffre_input');
        $k = (int) $request->input('k_decrypt');

        // Application de x = cesar^-1(y, k) = cesar(y, -k)
        $x = $this->cesar($y, -$k);

        return view('cesar.index', [
            'activeTab'           => 'decrypt',
            'texte_chiffre_input' => strtoupper($y),
            'k_decrypt'           => $k,
            'texte_dechiffre'     => $x,
        ]);
    }
}
