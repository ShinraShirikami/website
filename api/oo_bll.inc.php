<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/
class BLLSmartphone
{
    //class fields
    public $id= null;
    public $model;
    public $manufacturer;
    public $screenSize;
    public $screenDetails;
    public $operatingSystem;
    public $releaseDate;
    public $internalMemory;
    public $ram;
    public $width;
    public $height;
    public $depth;
    public $weight;
    public $ratingScore;
    public $recommendationDescription;
    public $cameraQuality;
    public $processorDetails;

    public function fromArray(stdClass $passoc ): void
    {
        foreach($passoc as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}

class BLLcomments
{
    //class fields
    public $phone_id= null;
    public $username;
    public $rating;
    public $comment;
    public $timestamp;
   
    public function fromArray(stdClass $passoc ): void
    {
        foreach($passoc as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }

}
?>
