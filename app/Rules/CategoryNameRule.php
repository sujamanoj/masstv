<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Category;

class CategoryNameRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */

    private $category_id;
    public function __construct($category_id = '')
    {
        $this->category_id = $category_id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if(!empty($this->category_id)){
            $name_exists = Category::where('id','!=',$this->category_id)->where('name',$value)->where('status',1)->exists();
        }else{
            $name_exists = Category::where('name',$value)->where('status',1)->exists();
        }

        if($name_exists){
            return false;
        }
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Category already exists with this name.';
    }
}
