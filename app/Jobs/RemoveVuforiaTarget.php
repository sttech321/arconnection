<?php

namespace App\Jobs;

use App\Models\Augmentation;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use VWS;

class RemoveVuforiaTarget implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $augmentation;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Augmentation $augmentation)
    {
        $this->augmentation = $augmentation;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $config = config('vws');
        $vws = VWS::create($config);
        $result = $vws->deleteTarget($this->augmentation->targetid);
        
        if ($result['status'] == 200) {
            $this->augmentation->vuforia_duplicated = 0;
            $this->augmentation->status = 'staged';
            $this->augmentation->targetid = null;
            $this->augmentation->save();
        }
    }
}
