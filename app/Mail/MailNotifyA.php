<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailNotifyA extends Mailable
{
    use Queueable, SerializesModels;

  use Queueable, SerializesModels;

    private $data =[];
    public function __construct($data)
    {   
        $this->data = $data;
       
    }

    
    /**
     * Get the message envelope.
     * 
     */
    public function build(){
        
        return $this->from('phoongnguyenhoang@gmail.com',"test")
        ->subject($this->data['subject'])
        ->view('/Fe/mail/email_nguoidung')->with("data",$this->data);
    }   
}
