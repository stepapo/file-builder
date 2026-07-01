<?php

declare(strict_types=1);

namespace Stepapo\FileBuilder\Config;


class PromotedParameter extends Parameter
{
	public bool $final = false;
	/** @var 'public'|'protected'|'private'|null */ public ?string $visibility = 'public';
	public bool $hide = false;
}
