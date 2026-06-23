<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cryptographie de César</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome pour les icônes --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* ── Variables de couleur ── */
        :root {
            --violet-fonce: #4c1d95;
            --violet:       #7c3aed;
            --violet-clair: #a78bfa;
            --bleu:         #2563eb;
            --vert:         #059669;
            --gris-fond:    #f1f5f9;
        }

        /* ── Corps de la page ── */
        body {
            background: linear-gradient(135deg, var(--violet-fonce) 0%, var(--bleu) 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 30px 0;
        }

        /* ── Carte principale ── */
        .carte-principale {
            border: none;
            border-radius: 24px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }

        /* ── En-tête ── */
        .en-tete {
            background: linear-gradient(135deg, var(--violet) 0%, var(--bleu) 100%);
            padding: 35px 40px;
            color: white;
        }

        .en-tete h1 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .badge-formule {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 6px 14px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
            display: inline-block;
            margin: 2px;
        }

        /* ── Onglets Bootstrap ── */
        .nav-tabs {
            border-bottom: 2px solid #e2e8f0;
            padding: 0 30px;
            background: #fafafa;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            font-weight: 600;
            color: #64748b;
            padding: 14px 20px;
            transition: all 0.2s;
        }

        .nav-tabs .nav-link:hover {
            color: var(--violet);
            border-bottom-color: var(--violet-clair);
        }

        .nav-tabs .nav-link.active {
            color: var(--violet);
            border-bottom-color: var(--violet);
            background: transparent;
        }

        /* ── Corps des onglets ── */
        .tab-content {
            padding: 35px 40px;
        }

        /* ── Champs de formulaire ── */
        .form-control:focus {
            border-color: var(--violet);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        .champ-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.1rem;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* ── Boutons ── */
        .btn-chiffrer {
            background: linear-gradient(135deg, var(--violet), var(--bleu));
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            font-weight: 700;
            color: white;
            font-size: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-chiffrer:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
            color: white;
        }

        .btn-dechiffrer {
            background: linear-gradient(135deg, var(--vert), #10b981);
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            font-weight: 700;
            color: white;
            font-size: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-dechiffrer:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
            color: white;
        }

        /* ── Bloc de résultat ── */
        .bloc-resultat {
            background: var(--gris-fond);
            border-radius: 16px;
            padding: 25px;
            margin-top: 28px;
            border: 1px solid #e2e8f0;
        }

        .case-texte {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 4px;
            border: 2px solid #e2e8f0;
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .case-texte.violet { border-color: var(--violet); color: var(--violet); }
        .case-texte.vert   { border-color: var(--vert);   color: var(--vert); }

        .fleche-milieu {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #94a3b8;
        }

        /* ── Explication ── */
        .boite-formule {
            background: linear-gradient(135deg, #ede9fe, #dbeafe);
            border-radius: 16px;
            padding: 25px 30px;
            border: 1px solid #c4b5fd;
            font-family: 'JetBrains Mono', monospace;
        }

        .boite-formule .formule-ligne {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--violet-fonce);
            margin-bottom: 4px;
        }

        .boite-formule .formule-detail {
            font-size: 0.85rem;
            color: #6d28d9;
        }

        .tableau-alphabet th {
            background: linear-gradient(135deg, var(--violet), var(--bleu));
            color: white;
            font-size: 0.75rem;
            text-align: center;
        }

        .tableau-alphabet td {
            text-align: center;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
        }

        .tableau-exemple thead {
            background: var(--gris-fond);
        }

        .label-champ {
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .pied-page {
            text-align: center;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            margin-top: 20px;
        }

        .badge-k {
            background: rgba(124,58,237,0.12);
            color: var(--violet);
            border-radius: 8px;
            padding: 4px 12px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="container py-2">
<div class="row justify-content-center">
<div class="col-xl-9 col-lg-10">

    {{-- En-tête --}}
    <div class="en-tete mb-0" style="border-radius: 24px 24px 0 0;">
        <h1><i class="fas fa-shield-halved me-3"></i>Cryptographie de César</h1>
        <p class="mb-2 opacity-75">Algorithme de chiffrement par substitution — lettres majuscules</p>
        <span class="badge-formule">y = cesar(x, k)</span>
        <span class="badge-formule">x = cesar⁻¹(y, k)</span>
    </div>

    {{-- Carte principale --}}
    <div class="card carte-principale" style="border-radius: 0 0 24px 24px;">

        {{-- Onglets --}}
        <ul class="nav nav-tabs" id="cesarOnglets" role="tablist">
            <li class="nav-item">
                <button class="nav-link {{ ($activeTab ?? 'encrypt') === 'encrypt' ? 'active' : '' }}"
                        data-bs-toggle="tab" data-bs-target="#onglet-encrypt" type="button">
                    <i class="fas fa-lock me-2"></i>Onglet 1 — Encryptage
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ ($activeTab ?? '') === 'decrypt' ? 'active' : '' }}"
                        data-bs-toggle="tab" data-bs-target="#onglet-decrypt" type="button">
                    <i class="fas fa-lock-open me-2"></i>Onglet 2 — Désencryptage
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link {{ ($activeTab ?? '') === 'explain' ? 'active' : '' }}"
                        data-bs-toggle="tab" data-bs-target="#onglet-explain" type="button">
                    <i class="fas fa-book-open me-2"></i>Onglet 3 — Explication
                </button>
            </li>
        </ul>

        <div class="tab-content">

            {{-- ════════════════════════════════════════
                ONGLET 1 : ENCRYPTAGE
            ════════════════════════════════════════ --}}
            <div class="tab-pane fade {{ ($activeTab ?? 'encrypt') === 'encrypt' ? 'show active' : '' }}"
                 id="onglet-encrypt">

                <h4 class="fw-bold mb-1"><i class="fas fa-lock text-primary me-2"></i>Encryptage</h4>
                <p class="text-muted mb-4">Entrez votre texte en clair et un décalage k pour obtenir le texte chiffré.</p>

                <form method="POST" action="{{ route('cesar.encrypt') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="label-champ">Texte en clair <span class="text-muted fw-normal">(x)</span></label>
                            <input type="text" name="texte_clair"
                                   class="form-control form-control-lg champ-code"
                                   placeholder="Ex : PROSPER"
                                   value="{{ old('texte_clair', $texte_clair ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="label-champ">Décalage <span class="text-muted fw-normal">(k)</span></label>
                            <input type="number" name="k_encrypt"
                                   class="form-control form-control-lg"
                                   placeholder="Ex : 4"
                                   value="{{ old('k_encrypt', $k_encrypt ?? '') }}">
                            <small class="text-muted">
                                <i class="fas fa-arrow-right text-success"></i> positif = avant &nbsp;
                                <i class="fas fa-arrow-left text-danger"></i> négatif = arrière
                            </small>
                        </div>
                    </div>

                    @if($errors->has('texte_clair') || $errors->has('k_encrypt'))
                    <div class="alert alert-danger mt-3 py-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Veuillez remplir tous les champs correctement.
                    </div>
                    @endif

                    <div class="mt-4">
                        <button type="submit" class="btn btn-chiffrer">
                            <i class="fas fa-lock me-2"></i>Chiffrer
                        </button>
                    </div>
                </form>

                {{-- Résultat encryptage --}}
                @isset($texte_chiffre)
                <div class="bloc-resultat">
                    <h5 class="fw-bold mb-3 text-muted">
                        <i class="fas fa-check-circle text-success me-2"></i>Résultat du chiffrement
                    </h5>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <small class="label-champ d-block mb-2">Texte clair (x)</small>
                            <div class="case-texte">{{ $texte_clair }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="fleche-milieu">
                                <span>→</span>
                                <span class="badge-k mt-1">k={{ $k_encrypt }}</span>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <small class="label-champ d-block mb-2">Texte chiffré (y)</small>
                            <div class="case-texte violet">{{ $texte_chiffre }}</div>
                        </div>
                    </div>
                </div>
                @endisset

            </div>

            {{-- ════════════════════════════════════════
                ONGLET 2 : DÉSENCRYPTAGE
            ════════════════════════════════════════ --}}
            <div class="tab-pane fade {{ ($activeTab ?? '') === 'decrypt' ? 'show active' : '' }}"
                 id="onglet-decrypt">

                <h4 class="fw-bold mb-1"><i class="fas fa-lock-open text-success me-2"></i>Désencryptage</h4>
                <p class="text-muted mb-4">Entrez le texte chiffré et le même décalage k utilisé pour chiffrer.</p>

                <form method="POST" action="{{ route('cesar.decrypt') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="label-champ">Texte chiffré <span class="text-muted fw-normal">(y)</span></label>
                            <input type="text" name="texte_chiffre_input"
                                   class="form-control form-control-lg champ-code"
                                   placeholder="Ex : TVSWTIV"
                                   value="{{ old('texte_chiffre_input', $texte_chiffre_input ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="label-champ">Décalage <span class="text-muted fw-normal">(k)</span></label>
                            <input type="number" name="k_decrypt"
                                   class="form-control form-control-lg"
                                   placeholder="Ex : 4"
                                   value="{{ old('k_decrypt', $k_decrypt ?? '') }}">
                            <small class="text-muted">Le même k que celui utilisé pour chiffrer</small>
                        </div>
                    </div>

                    @if($errors->has('texte_chiffre_input') || $errors->has('k_decrypt'))
                    <div class="alert alert-danger mt-3 py-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Veuillez remplir tous les champs correctement.
                    </div>
                    @endif

                    <div class="mt-4">
                        <button type="submit" class="btn btn-dechiffrer">
                            <i class="fas fa-lock-open me-2"></i>Déchiffrer
                        </button>
                    </div>
                </form>

                {{-- Résultat désencryptage --}}
                @isset($texte_dechiffre)
                <div class="bloc-resultat">
                    <h5 class="fw-bold mb-3 text-muted">
                        <i class="fas fa-check-circle text-success me-2"></i>Résultat du déchiffrement
                    </h5>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <small class="label-champ d-block mb-2">Texte chiffré (y)</small>
                            <div class="case-texte violet">{{ $texte_chiffre_input }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="fleche-milieu">
                                <span>→</span>
                                <span class="badge-k mt-1">-k={{ $k_decrypt }}</span>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <small class="label-champ d-block mb-2">Texte déchiffré (x)</small>
                            <div class="case-texte vert">{{ $texte_dechiffre }}</div>
                        </div>
                    </div>
                </div>
                @endisset

            </div>

            {{-- ════════════════════════════════════════
                ONGLET 3 : EXPLICATION
            ════════════════════════════════════════ --}}
            <div class="tab-pane fade {{ ($activeTab ?? '') === 'explain' ? 'show active' : '' }}"
                 id="onglet-explain">

                <h4 class="fw-bold mb-1"><i class="fas fa-book-open text-warning me-2"></i>Explication</h4>
                <p class="text-muted mb-4">Comprendre le fonctionnement du chiffre de César.</p>

                {{-- Contexte historique --}}
                <div class="alert alert-light border mb-4">
                    <strong><i class="fas fa-landmark me-2 text-warning"></i>Contexte historique</strong><br>
                    Jules César (100 av. J.-C. – 44 av. J.-C.) utilisait ce système de chiffrement pour ses
                    communications militaires. Le principe est simple : chaque lettre du message est remplacée
                    par une autre lettre située un nombre fixe de positions plus loin dans l'alphabet.
                </div>

                {{-- Formules --}}
                <div class="boite-formule mb-4">
                    <div class="row">
                        <div class="col-md-6 border-end pe-4">
                            <div class="formule-ligne">Chiffrement :</div>
                            <div class="formule-ligne">y = cesar(x, k)</div>
                            <div class="formule-detail mt-1">y[i] = (x[i] + k) mod 26</div>
                        </div>
                        <div class="col-md-6 ps-4">
                            <div class="formule-ligne">Déchiffrement :</div>
                            <div class="formule-ligne">x = cesar⁻¹(y, k)</div>
                            <div class="formule-detail mt-1">x[i] = (y[i] − k + 26) mod 26</div>
                        </div>
                    </div>
                </div>

                {{-- Tableau alphabet --}}
                <h5 class="fw-bold mb-3">L'alphabet numéroté</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered tableau-alphabet">
                        <thead>
                            <tr>
                                @foreach(range(1, 26) as $i)
                                <th>{{ $i }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach(range('A', 'Z') as $lettre)
                                <td>{{ $lettre }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Exemple PROSPER --}}
                <h5 class="fw-bold mb-3">Exemple : chiffrement de « PROSPER » avec k = 4</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered text-center tableau-exemple">
                        <thead>
                            <tr>
                                <th>Lettre (x)</th>
                                <th>Position initiale</th>
                                <th>Calcul</th>
                                <th>Nouvelle position</th>
                                <th>Lettre chiffrée (y)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $exemple = [
                                ['P', 16, '16 + 4', 20, 'T'],
                                ['R', 18, '18 + 4', 22, 'V'],
                                ['O', 15, '15 + 4', 19, 'S'],
                                ['S', 19, '19 + 4', 23, 'W'],
                                ['P', 16, '16 + 4', 20, 'T'],
                                ['E',  5,  '5 + 4',  9, 'I'],
                                ['R', 18, '18 + 4', 22, 'V'],
                            ];
                            @endphp
                            @foreach($exemple as $ligne)
                            <tr>
                                <td class="fw-bold fs-5" style="font-family:'JetBrains Mono',monospace">{{ $ligne[0] }}</td>
                                <td>{{ $ligne[1] }}</td>
                                <td><span style="font-family:'JetBrains Mono',monospace">{{ $ligne[2] }} = {{ $ligne[3] }}</span></td>
                                <td>{{ $ligne[3] }}</td>
                                <td class="fw-bold fs-5" style="font-family:'JetBrains Mono',monospace;color:var(--violet)">{{ $ligne[4] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="fw-bold text-end">PROSPER chiffré avec k = 4 :</td>
                                <td class="fw-bold fs-5" style="font-family:'JetBrains Mono',monospace;color:var(--violet)">TVSWTIV</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Remarque modulo --}}
                <div class="alert alert-primary">
                    <strong><i class="fas fa-circle-info me-2"></i>Le rôle du modulo 26</strong><br>
                    L'alphabet a 26 lettres. Quand le décalage dépasse Z, on repart depuis A.
                    C'est pour ça qu'on utilise <code>mod 26</code>. Par exemple : Z (position 26) + 1 = A (position 1).<br>
                    Pour les <strong>décalages négatifs</strong>, on ajoute 26 avant d'appliquer le modulo
                    pour éviter d'obtenir une position négative.
                </div>

            </div>
        </div>{{-- fin tab-content --}}
    </div>{{-- fin carte-principale --}}

    <p class="pied-page">AKOUEDENOUDJE Salomon &mdash; Informatique de Gestion &mdash; ENEAM &mdash; 2026</p>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
