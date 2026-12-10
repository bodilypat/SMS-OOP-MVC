<?php
/**
 * Represents and manages a customer record.
 */
class Customer
{
    /** @var int|null */
    private $id;

    /** @var string|null */
    private $name;

    /** @var string|null */
    private $email;

    /** @var string|null */
    private $phone;

    /** @var string|null */
    private $address;

    /**
     * @param array|int|null $id Customer data, or the customer ID
     * @param string|null    $name
     * @param string|null    $email
     * @param string|null    $phone
     * @param string|null    $address
     */
    public function __construct($id = null, $name = null, $email = null, $phone = null, $address = null)
    {
        if (is_array($id)) {
            $data = $id;
            $id = isset($data['id']) ? $data['id'] : null;
            $name = isset($data['name']) ? $data['name'] : null;
            $email = isset($data['email']) ? $data['email'] : null;
            $phone = isset($data['phone']) ? $data['phone'] : null;
            $address = isset($data['address']) ? $data['address'] : null;
        }

        $this->id = $id !== null ? (int) $id : null;
        $this->setName($name);
        $this->setEmail($email);
        $this->setPhone($phone);
        $this->setAddress($address);
    }

    public function getId()
    {
        return $this->id;
    }

    /**
     * @param int|string|null $id
     * @return $this
     */
    public function setId($id)
    {
        $this->id = $id !== null && $id !== '' ? (int) $id : null;
        return $this;
    }

    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     * @return $this
     */
    public function setName($name)
    {
        $this->name = $name !== null ? trim((string) $name) : null;
        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }

    /**
     * @param string|null $email
     * @return $this
     */
    public function setEmail($email)
    {
        $this->email = $email !== null ? trim((string) $email) : null;
        return $this;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    /**
     * @param string|null $phone
     * @return $this
     */
    public function setPhone($phone)
    {
        $this->phone = $phone !== null ? trim((string) $phone) : null;
        return $this;
    }

    public function getAddress()
    {
        return $this->address;
    }

    /**
     * @param string|null $address
     * @return $this
     */
    public function setAddress($address)
    {
        $this->address = $address !== null ? trim((string) $address) : null;
        return $this;
    }

    /**
     * Validate required customer fields.
     *
     * @throws InvalidArgumentException
     */
    public function validate()
    {
        if ($this->name === null || $this->name === '') {
            throw new InvalidArgumentException('Customer name is required.');
        }

        if ($this->email !== null && $this->email !== '' && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Customer email is invalid.');
        }

        return true;
    }

    public function toArray()
    {
        return array(
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address
        );
    }
}
