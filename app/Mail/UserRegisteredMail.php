<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserRegisteredMail extends Mailable
{
   use Queueable, SerializesModels;

  use Queueable, SerializesModels;

    private $_mail  =[];
    public function __construct($_mail )
    {   
        $this->_mail  = $_mail ;
       
    }

    
    /**
     * Get the message envelope.
     * 
     */
    public function build(){
        
        return $this->from('phoongnguyenhoang@gmail.com',"test")
        ->subject($this->_mail['subject'])
        ->view('/Fe/mail/email-register')->with("data",$this->_mail);
    }   
}