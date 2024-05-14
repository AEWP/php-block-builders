<?php
/**
 * Trait OutputTrait
 *
 * @package PhpBlockBuilders\Helper
 */

namespace PhpBlockBuilders\Helper;

use PhpBlockBuilders\Enum\OutputEnum;

/**
 * Trait OutputTrait
 *
 * @package PhpBlockBuilders\Helper
 */
trait OutputTrait {


	public function get_output( OutputEnum $output ): array|string {
		return $this->{strtolower( $output->name )}( $this->block );
	}





	/**
	 * Render a block for front end.
	 *
	 * @return string
	 */
	private function render(): string {
		return \render_block( $this->block->get_array() ?? [] ) ?? '';
	}


	/**
	 * Return block HTML with attributes as comments for use in editor.
	 *
	 * @return string
	 */
	private function serialize(): string {
		return serialize_block( $this->block->get_array() ?? [] ) ?? '';
	}

	/**
	 * Return the block data as an array ready to use in register_post_type templates.
	 *
	 * @return array
	 */
	private function template( ): array {

		return [];
	}
}
