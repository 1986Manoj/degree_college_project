<?php

namespace App\Observers;

use App\Models\SubmitFeesReceipt;

class SubmitFeesReceiptObserver
{
    /**
     * Handle the SubmitFeesReceipt "created" event.
     *
     * @param  \App\Models\SubmitFeesReceipt  $submitFeesReceipt
     * @return void
     */
    public function created(SubmitFeesReceipt $submitFeesReceipt)
    {
        //
    }

    /**
     * Handle the SubmitFeesReceipt "updated" event.
     *
     * @param  \App\Models\SubmitFeesReceipt  $submitFeesReceipt
     * @return void
     */
    public function updated(SubmitFeesReceipt $submitFeesReceipt)
    {
        //
    }

    /**
     * Handle the SubmitFeesReceipt "deleted" event.
     *
     * @param  \App\Models\SubmitFeesReceipt  $submitFeesReceipt
     * @return void
     */
    public function deleted(SubmitFeesReceipt $submitFeesReceipt)
    {
        //
    }

    /**
     * Handle the SubmitFeesReceipt "restored" event.
     *
     * @param  \App\Models\SubmitFeesReceipt  $submitFeesReceipt
     * @return void
     */
    public function restored(SubmitFeesReceipt $submitFeesReceipt)
    {
        //
    }

    /**
     * Handle the SubmitFeesReceipt "force deleted" event.
     *
     * @param  \App\Models\SubmitFeesReceipt  $submitFeesReceipt
     * @return void
     */
    public function forceDeleted(SubmitFeesReceipt $submitFeesReceipt)
    {
        //
    }
}
