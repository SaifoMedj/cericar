<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Internaute;
use app\models\Reservation;
use app\models\Voyage;
use app\models\Trajet;

class SiteController extends Controller
{
    // Désactive le contrôle CSRF pour quelques actions AJAX ciblées.
    public function beforeAction($action)
    {
        $csrfFree = ['login-ajax', 'signup-ajax', 'logout-ajax', 'reserver-voyage', 'proposer-voyage'];
        if (in_array($action->id, $csrfFree, true)) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    /**
     * {@inheritdoc}
     */
    // Déclare les filtres d'accès et les verbes HTTP autorisés.
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    

   // Affiche la page de test d'un internaute avec ses voyages et réservations.
   public function actionTest($pseudo)
{
    
    $user = Internaute::getUserByIdentifiant($pseudo);

   
    if (!$user) {
        throw new \yii\web\NotFoundHttpException("Utilisateur inconnu.");
    }

    
   if ($user->permis == null || $user->permis == '') {
    $voyages = [];   
} else {
    $voyages = $user->voyages;
}

    
    $reservations = $user->reservations;

    return $this->render('test', [
        'user' => $user,
        'voyages' => $voyages,
        'reservations' => $reservations,
    ]);
}






// Traite la recherche de voyages (HTML ou JSON selon la requête).
public function actionRechercherVoyage()
{
    
    $request = Yii::$app->request; 

    $depart = trim((string)$request->get('depart', '')); 
    $arrivee = trim((string)$request->get('arrivee', '')); 
    $nbPersonnes = max(1, (int)$request->get('nbPersonnes', 1)); 

    $rechercheLancee = ($depart !== '' && $arrivee !== ''); 
    $trajetExiste = false; 
    $resultats = []; 
    $existeMaisTropPetit = false; 
    $message = null; 
    $statut = 'info'; 

    if ($rechercheLancee) { 
        $trajet = \app\models\Trajet::getTrajet($depart, $arrivee); 

        if ($trajet) { 
            $trajetExiste = true;
            $voyages = \app\models\Voyage::getVoyagesByTrajetId($trajet->id);

            foreach ($voyages as $v) { // boucle sur chaque voyage proposé
                if ($nbPersonnes > $v->nbplacedispo) { 
                    $existeMaisTropPetit = true;
                    continue;
                }

                $placesReservees = 0; 
                foreach ($v->reservations as $r) {
                    $placesReservees += $r->nbplaceresa; // ajouter les places reserves
                }

                $placesRestantes = $v->nbplacedispo - $placesReservees; // capacitee restante
                $estComplet = ($placesRestantes < $nbPersonnes); 
                $distance = $v->trajet0->distance ;
                $coutTotal = $v->tarif  * $distance * $nbPersonnes;

                $resultats[] = [ 
                    'voyage' => $v,
                    'estComplet' => $estComplet,
                    'placesRestantes' => max(0, $placesRestantes),
                    'coutTotal' => $coutTotal,
                ];
            }
        }
    }

    
    if (!$rechercheLancee) { 
        $message = "Veuillez saisir les critères de recherche.";
        $statut = 'warning';
    } elseif (!$trajetExiste) { 
        $message = "Aucun trajet trouvé entre $depart et $arrivee.";
        $statut = 'warning';
    } elseif (empty($resultats) && $existeMaisTropPetit) { 
        $message = "Aucune voiture ne peut accueillir $nbPersonnes personnes.";
        $statut = 'warning';
    } elseif (empty($resultats)) {
        $message = "Aucun voyage disponible pour ce trajet.";
        $statut = 'warning';
    } else { 
        $message = count($resultats) . " voyage(s) trouvé(s).";
        $statut = 'success';
    }

    if ($request->isAjax && !$request->get('nav')) {
        Yii::$app->response->format = Response::FORMAT_JSON; 
        $html = $this->renderPartial('_resultats', [
            'resultats' => $resultats, 
            'nbPersonnes' => $nbPersonnes,
        ]);

        return ['message' => $message, 'statut' => $statut, 'html' => $html]; 
    }

    
    if ($request->get('nav')) {
        $this->layout = false;
        return $this->renderPartial('rechercher-voyage', [
            'resultats' => $resultats,
            'message' => $message,
            'statut' => $statut,
        ]);
    }

    return $this->render('rechercher-voyage', [ 
        'resultats' => $resultats,
        'message' => $message,
        'statut' => $statut,
    ]);
}

    // Affiche la page compte (et supporte le rendu partiel en AJAX).
    public function actionCompte()
    {
        $user = Yii::$app->user->identity;
        $voyages = $user ? $user->voyages : [];
        $reservations = $user ? $user->reservations : [];
        if (Yii::$app->request->get('nav')) {
            $this->layout = false;
            return $this->renderPartial('compte', [
                'user' => $user,
                'voyages' => $voyages,
                'reservations' => $reservations,
            ]);
        }
        return $this->render('compte', [
            'user' => $user,
            'voyages' => $voyages,
            'reservations' => $reservations,
        ]);
    }

    // Affiche la page de proposition de voyage (ou redirige si non connecté).
    public function actionProposer()
    {
        if (Yii::$app->user->isGuest) {
            $user = null;
            $voyages = [];
            $reservations = [];
            if (Yii::$app->request->get('nav')) {
                $this->layout = false;
                return $this->renderPartial('compte', [
                    'user' => $user,
                    'voyages' => $voyages,
                    'reservations' => $reservations,
                ]);
            }
            return $this->redirect(['site/compte']);
        }

        if (Yii::$app->request->get('nav')) {
            $this->layout = false;
            return $this->renderPartial('proposer');
        }
        return $this->render('proposer');
    }

    // Centralise l'affichage des erreurs, y compris en AJAX.
    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception === null) {
            return $this->render('error');
        }
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['statut' => 'error', 'message' => $exception->getMessage()];
        }
        return $this->render('error', ['exception' => $exception]);
    }


    // Authentifie un utilisateur via AJAX.
    public function actionLoginAjax()
    {
        $request = Yii::$app->request;
        Yii::$app->response->format = Response::FORMAT_JSON;

        $pseudo = trim((string)$request->post('pseudo', ''));
        $pass = (string)$request->post('pass', '');

        if ($pseudo === '' || $pass === '') {
            return ['statut' => 'warning', 'message' => 'Pseudo et mot de passe requis.'];
        }

        $user = Internaute::findByUsername($pseudo);
        if (!$user || !$user->validatePassword($pass)) {
            return ['statut' => 'error', 'message' => 'Identifiants invalides.'];
        }

        Yii::$app->user->login($user, 0);
        return ['statut' => 'success', 'message' => "Connecté en tant que $pseudo", 'pseudo' => $pseudo];
    }

    // Déconnecte l'utilisateur via AJAX.
    public function actionLogoutAjax()
    {
        $request = Yii::$app->request;
        Yii::$app->response->format = Response::FORMAT_JSON;

        Yii::$app->user->logout();
        return ['statut' => 'info', 'message' => 'Déconnecté.'];
    }

    // Inscrit un nouvel utilisateur via AJAX.
    public function actionSignupAjax()
    {
        $request = Yii::$app->request;
        Yii::$app->response->format = Response::FORMAT_JSON;

        $pseudo = trim((string)$request->post('pseudo', ''));
        $pass = (string)$request->post('pass', '');
        $nom = trim((string)$request->post('nom', ''));
        $prenom = trim((string)$request->post('prenom', ''));
        $mail = trim((string)$request->post('mail', ''));
        $permis = trim((string)$request->post('permis', ''));
        $photo = trim((string)$request->post('photo', ''));

        if ($pseudo === '' || $pass === '' || $nom === '' || $prenom === '' || $mail === '') {
            return ['statut' => 'warning', 'message' => 'Tous les champs obligatoires doivent être remplis.'];
        }
        if (Internaute::findOne(['pseudo' => $pseudo])) {
            return ['statut' => 'warning', 'message' => 'Pseudo déjà pris.'];
        }
        // Colonne photo NOT NULL : si aucune URL fournie, on met un placeholder simple
        if ($photo === '') {
            $photo = 'https://via.placeholder.com/150';
        }

        $u = new Internaute();
        $u->pseudo = $pseudo;
        $u->pass = $pass;
        $u->nom = $nom;
        $u->prenom = $prenom;
        $u->mail = $mail;
        $u->permis = ($permis === '') ? null : $permis;
        $u->photo = $photo;

        if (!$u->save(false)) {
            return ['statut' => 'error', 'message' => 'Impossible de créer le compte.'];
        }

        Yii::$app->user->login($u, 0);
        return ['statut' => 'success', 'message' => "Compte créé et connecté ($pseudo).", 'pseudo' => $pseudo];
    }

    // Enregistre une réservation via AJAX.
    public function actionReserverVoyage()
    {
        $request = Yii::$app->request;
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->user->isGuest) {
            return ['statut' => 'error', 'message' => 'Connexion requise pour réserver.'];
        }

        $voyageId = (int)$request->post('voyageId', 0);
        $nbPersonnes = max(1, (int)$request->post('nbPersonnes', 1));

        $res = new Reservation();
        $res->voyage = $voyageId;
        $res->voyageur = Yii::$app->user->id;
        $res->nbplaceresa = $nbPersonnes;

        if (!$res->save(false)) {
            return ['statut' => 'error', 'message' => 'Impossible d\'enregistrer la réservation.'];
        }

        return ['statut' => 'success', 'message' => 'Réservation enregistrée.'];
    }

    // Enregistre une proposition de voyage via AJAX.
    public function actionProposerVoyage()
    {
        $request = Yii::$app->request;
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (Yii::$app->user->isGuest) {
            return ['statut' => 'error', 'message' => 'Connexion requise pour proposer un voyage.'];
        }

        $trajetId = (int)$request->post('trajetId', 0);
        $depart = trim((string)$request->post('depart', ''));
        $arrivee = trim((string)$request->post('arrivee', ''));
        $typeId = (int)$request->post('typeId', 0);
        $marqueId = (int)$request->post('marqueId', 0);
        $tarif = (float)$request->post('tarif', 0);
        $nbPlace = max(1, (int)$request->post('nbPlace', 1));
        $nbBagage = max(0, (int)$request->post('nbBagage', 0));
        $rawHeureDepart = (int)$request->post('heureDepart', 0);
        $heureDepart = $rawHeureDepart;
        $contraintes = trim((string)$request->post('contraintes', ''));

        // Normalise l'heure de départ si l'utilisateur saisit HHMM
        if ($rawHeureDepart > 23) {
            $h = (int)floor($rawHeureDepart / 100);
            $m = (int)($rawHeureDepart % 100);
            if ($h >= 0 && $h <= 23 && $m >= 0 && $m <= 59) {
                $heureDepart = $h;
            }
        }
        if ($heureDepart < 0 || $heureDepart > 23) {
            return ['statut' => 'warning', 'message' => 'Heure de départ invalide (0-23).'];
        }

        if (!$trajetId && ($depart === '' || $arrivee === '')) {
            return ['statut' => 'warning', 'message' => 'Trajet (ou villes) et tarif sont obligatoires.'];
        }

        $trajet = null;
        if ($trajetId) {
            $trajet = Trajet::findOne($trajetId);
        } else {
            $trajet = Trajet::getTrajet($depart, $arrivee);
        }
        if (!$trajet) {
            return ['statut' => 'warning', 'message' => 'Trajet introuvable. Création non autorisée sur la base, choisissez un trajet existant.'];
        }

        if (!$typeId || !$marqueId) {
            return ['statut' => 'warning', 'message' => 'Type véhicule et marque sont obligatoires.'];
        }

        $voyage = new Voyage();
        $voyage->trajet = $trajet->id;
        $voyage->conducteur = Yii::$app->user->id;
        $voyage->idtypev = $typeId;
        $voyage->idmarquev = $marqueId;
        $voyage->tarif = $tarif;
        $voyage->nbplacedispo = $nbPlace;
        $voyage->nbbagage = $nbBagage;
        $voyage->heuredepart = $heureDepart;
        $voyage->contraintes = $contraintes ?: null;

        try {
            if (!$voyage->save(false)) {
                return ['statut' => 'error', 'message' => 'Impossible d\'enregistrer le voyage.'];
            }
        } catch (\Throwable $e) {
            return ['statut' => 'error', 'message' => 'Erreur base de données: ' . $e->getMessage()];
        }

        $heureArrivee = $this->calcHeureArrivee($heureDepart, (int)$trajet->distance);
        $message = 'Voyage proposé avec succès.';
        if ($heureArrivee !== null) {
            $message .= " Heure d'arrivée estimée : $heureArrivee.";
        }

        return ['statut' => 'success', 'message' => $message, 'heureArrivee' => $heureArrivee];
    }

    // Calcule l'heure d'arrivée en ajoutant la durée (en minutes) à l'heure de départ.
    private function calcHeureArrivee($heureDepart, $distanceMinutes)
    {
        $h = (int)floor($heureDepart / 100);
        $m = (int)($heureDepart % 100);
        if ($h < 0 || $h > 23 || $m < 0 || $m > 59) {
            return null;
        }
        $total = $h * 60 + $m + (int)$distanceMinutes;
        $total = $total % (24 * 60);
        $newH = (int)floor($total / 60);
        $newM = (int)($total % 60);
        return sprintf('%02d:%02d', $newH, $newM);
    }

}
