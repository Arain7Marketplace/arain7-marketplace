public function role()
{
    return $this->belongsTo(Role::class);
}

public function seller()
{
    return $this->hasOne(Seller::class);
}

public function customer()
{
    return $this->hasOne(Customer::class);
}