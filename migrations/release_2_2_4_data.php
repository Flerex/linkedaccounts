<?php
/**
 *
 * Linked Accounts extension for phpBB 3.2
 *
 * @copyright (c) 2018 Flerex
 * @license       GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace flerex\linkedaccounts\migrations;

class release_2_2_4_data extends \phpbb\db\migration\migration
{

	static public function depends_on()
	{
		return array('\flerex\linkedaccounts\migrations\release_2_2_0_data');
	}

	/**
	 * Remove the invalid links that earlier versions could leave behind
	 */
	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'remove_invalid_links'))),
		);
	}

	/**
	 * Deletes links to members that no longer exist, links of an account
	 * with itself and links with the guest account
	 */
	public function remove_invalid_links()
	{
		$existing_users = 'SELECT user_id FROM ' . $this->table_prefix . 'users';

		$sql = 'DELETE FROM ' . $this->table_prefix . 'flerex_linkedaccounts
			WHERE user_id NOT IN (' . $existing_users . ')
				OR linked_user_id NOT IN (' . $existing_users . ')
				OR user_id = linked_user_id
				OR user_id = ' . ANONYMOUS . '
				OR linked_user_id = ' . ANONYMOUS;

		$this->db->sql_query($sql);
	}
}
