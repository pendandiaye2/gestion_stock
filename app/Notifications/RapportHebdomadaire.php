<?php

namespace App\Notifications;

use App\Models\Alerte;
use App\Models\Stock;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RapportHebdomadaire extends Notification
{
    use Queueable;

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $alertes = Alerte::where('traitee', false)->with('produit', 'entrepot')->get();
        $valeurStock = Stock::join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->selectRaw('SUM(stocks.quantite * stocks.valeur_unitaire) as total')
            ->value('total') ?? 0;

        $mail = (new MailMessage)
            ->subject('📦 Rapport Hebdomadaire — Gestion des Stocks')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Voici le rapport hebdomadaire de votre stock.')
            ->line('**Valeur totale du stock : ' . number_format($valeurStock, 0, ',', ' ') . ' FCFA**')
            ->line('**Alertes actives : ' . $alertes->count() . '**');

        foreach ($alertes->take(5) as $alerte) {
            $mail->line('⚠️ ' . $alerte->produit->designation . ' — ' . $alerte->quantite_actuelle . ' unités restantes');
        }

        return $mail
            ->action('Voir le panel', url('/admin'))
            ->line('Merci de traiter les alertes rapidement.');
    }
}