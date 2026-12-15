<?php
require_once __DIR__ . '/../utils/autoloader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException; //as --> ajout IA car PHP a déjà une classe exception. Le but est d'éviter des problèmes si on doit écrire dans Mailer.php throw new Exception()...

class Mailer {
    private const FICHIER_CONFIGURATION = __DIR__ . '/../../config/mail.ini';
    private const CLES_OBLIGATOIRES = ['host', 'port', 'authentication', 'from_email', 'from_name']; //suggestion IA --> liste qui vérifie si les éléments voulus se trouvent bien dans mail.ini

    private string $hote;
    private int $port;
    private bool $authentification;
    private string $utilisateur;
    private string $motDePasse;
    private string $emailExpediteur;
    private string $nomExpediteur;

    //même réflexe que dans les autres classes (ex : Recette.php) : un Mailer mal configuré ne peut pas exister. Donc on teste dans le constructeur si tout est ok.
    public function __construct() {
        if (!is_file(self::FICHIER_CONFIGURATION)) { //si le fichier mail.ini n'existe pas
            throw $this->erreurConfiguration('fichier mail.ini introuvable'); //les erreurs présentes dans cette partie du code sont destinés au developpeur donc on ne passe pas par le fichier de traduction.
        }

        $config = parse_ini_file(self::FICHIER_CONFIGURATION); //lit mail.ini et le transforme en tableau php --> ex : $config['host'] vaut "mailpit"

        if ($config === false) {
            throw $this->erreurConfiguration('fichier mail.ini illisible');
        }

        foreach (self::CLES_OBLIGATOIRES as $cle) { //vérifie que chaque clé obligatoire est présente dans mail.ini
            if (!array_key_exists($cle, $config)) {
                throw $this->erreurConfiguration("clé manquante dans mail.ini : $cle");
            }
        }

        $port = filter_var($config['port'], FILTER_VALIDATE_INT); //parse_ini_file renvoie tout en texte mais pour private int port on a besoin d'un nombre. 
        //FILTER_VALIDATE_INT vérifie si c'est un entier, si oui il renvoie le nombre.

        if ($port === false) {
            throw $this->erreurConfiguration('port invalide dans mail.ini');
        }

        $this->hote = $config['host'];
        $this->port = $port;
        $this->authentification = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
        $this->utilisateur = $config['username'] ?? '';
        $this->motDePasse = $config['password'] ?? '';
        $this->emailExpediteur = $config['from_email'];
        $this->nomExpediteur = $config['from_name'];
    }

    public function envoyer(string $destinataire, string $sujet, string $corpsHtml, string $corpsTexte): void { //fonction public pour envoyer le mail (c'est ce que les pages appellent pour envoyer un mail). corpsHtml --> version texte mise en forme, corpsTexte --> texte brute
        //la suite du code provient des slides du cours ("Gestion et envoi des e-mails", slide 23 à 24)
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $this->hote;
            $mail->Port = $this->port;
            $mail->SMTPAuth = $this->authentification;

            //identifiants et chiffrement seulement si le serveur les demande (pas pour Mailpit)
            if ($this->authentification) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $this->utilisateur;
                $mail->Password = $this->motDePasse;
            }

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom($this->emailExpediteur, $this->nomExpediteur);
            $mail->addAddress($destinataire);

            $mail->isHTML(true);
            $mail->Subject = $sujet;
            $mail->Body = $corpsHtml;
            $mail->AltBody = $corpsTexte;

            $mail->send();

            //les éléments qui suivent ne viennent plus des slides du cours.
            //suggestion IA
        } catch (PHPMailerException $e) { //"Si une exception de PHPMailer est lancée, attrape-la dans la variable $e et exécute ce qui suit."
            //va dans les logs du serveur, jamais affiché à l'écran
            error_log($mail->ErrorInfo); //pour écrire dans les logs --> pour savoir pourquoi l'envoie échoue.
            throw new RuntimeException('erreur_mail_envoi'); //ce que voit l'utilisateur quand il y a un problème.
        }
    }

    //suggestion IA
    private function erreurConfiguration(string $detail): RuntimeException { //detail est ce que l'on veut noter, ex : "Port invalide". RuntimeException --> renvoie une exception (objet) sans la lancer.
        error_log("Configuration mail invalide : $detail"); //écrit les détails dans le log du serveur.
        return new RuntimeException('erreur_mail_config'); //ce que l'utilisateur verra.
    }
}
