<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientContactUs extends Model
{
    public $table = "client_contact_us";

    protected $fillable = ['company_name', 'contact_name', 'email', 'phone', 'subject', 'industry', 'message'];

    public static function getAllClientContactDetails($limit=0,$offset=0,$search=0,$order=0,$type='DESC')
    {
    	$query = ClientContactUs::query();
    	$query = $query->select('client_contact_us.*');
    	
        if (isset($limit) && $limit > 0) {
            $query = $query->limit($limit);
        }
        if (isset($offset) && $offset > 0) {
            $query = $query->offset($offset);
        }
        if (isset($order) && $order !='') {
            $query = $query->orderBy($order,$type);
        }

        if (isset($search) && $search != '')
        {
            $query = $query->where(function($query) use ($search)
            {
                $date_search = false;
                $date_array = explode("-",$search);
                if(isset($date_array) && sizeof($date_array)>0){
                    $stamp = strtotime($search);
                    if (is_numeric($stamp)){
                        $month = date( 'm', $stamp);
                        $day = date( 'd', $stamp);
                        $year = date( 'Y', $stamp);

                        if(checkdate($month, $day, $year)){
                            $date_search = true;
                        }
                    }
                }

                $query = $query->where('client_contact_us.created_at','like',"%$search%");
                $query = $query->orwhere('client_contact_us.name','like',"%$search%");
                $query = $query->orwhere('client_contact_us.contact_name','like',"%$search%");
                $query = $query->orwhere('client_contact_us.email','like',"%$search%");
                $query = $query->orwhere('client_contact_us.phone','like',"%$search%");
                $query = $query->orwhere('client_contact_us.industry','like',"%$search%");
                $query = $query->orwhere('client_contact_us.message','like',"%$search%");

                if($date_search){ 

                    $dateClass = new Date();
                    $search_string = $dateClass->changeDMYtoYMD($search);
                    $from_date = date("Y-m-d 00:00:00",strtotime($search_string));
                    $to_date = date("Y-m-d 23:59:59",strtotime($search_string));
                    $query = $query->orwhere('client_contact_us.created_at','>=',"$from_date");
                    $query = $query->Where('client_contact_us.created_at','<=',"$to_date");
                }
            });
        }
        
    	$res = $query->get();

    	$contact = array();
    	$i = 0;
    	foreach ($res as $key => $value)
    	{
    		$contact[$i]['id'] = $value->id;
            $contact[$i]['inquiry_date'] = date("d-m-Y", strtotime($value->created_at));
    		$contact[$i]['name'] = $value->name;
            $contact[$i]['contact_name'] = $value->contact_name;
    		$contact[$i]['email'] = $value->email;
    		$contact[$i]['phone_no'] = $value->phone;
    		$contact[$i]['industry'] = $value->industry;
    		$contact[$i]['message'] = $value->message;
    		$i++;
    	}

    	return $contact;
    }

    public static function getAllClientContactDetailsCount($search)
    {
        $query = ClientContactUs::query();
        $query = $query->select('client_contact_us.*');

        if (isset($search) && $search != '')
        {
            $query = $query->where(function($query) use ($search)
            {
                $date_search = false;
                $date_array = explode("-",$search);
                if(isset($date_array) && sizeof($date_array)>0){
                    $stamp = strtotime($search);
                    if (is_numeric($stamp)){
                        $month = date( 'm', $stamp);
                        $day = date( 'd', $stamp);
                        $year = date( 'Y', $stamp);

                        if(checkdate($month, $day, $year)){
                            $date_search = true;
                        }
                    }
                }
                
                $query = $query->where('client_contact_us.created_at','like',"%$search%");
                $query = $query->orwhere('client_contact_us.name','like',"%$search%");
                $query = $query->orwhere('client_contact_us.contact_name','like',"%$search%");
                $query = $query->orwhere('client_contact_us.email','like',"%$search%");
                $query = $query->orwhere('client_contact_us.phone','like',"%$search%");
                $query = $query->orwhere('client_contact_us.industry','like',"%$search%");
                $query = $query->orwhere('client_contact_us.message','like',"%$search%");

                if($date_search){ 

                    $dateClass = new Date();
                    $search_string = $dateClass->changeDMYtoYMD($search);
                    $from_date = date("Y-m-d 00:00:00",strtotime($search_string));
                    $to_date = date("Y-m-d 23:59:59",strtotime($search_string));
                    $query = $query->orwhere('client_contact_us.created_at','>=',"$from_date");
                    $query = $query->Where('client_contact_us.created_at','<=',"$to_date");
                }
            });
        }

        $response = $query->count();
        return $response;
    }
}
