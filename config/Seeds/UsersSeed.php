<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

/**
 * Users seed.
 */
class UsersSeed extends AbstractSeed
{
    /**
     * Run Method.
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Hana',
                'created' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Han',
                'created' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Mummy',
                'created' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Daddy',
                'created' => date('Y-m-d H:i:s'),
            ],
        ];

        $table = $this->table('users');
        $table->insert($data)->save();
    }
}
