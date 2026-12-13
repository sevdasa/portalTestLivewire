<div class="portal-drawer-groups">
                    @foreach ($portalDrawerGroups as $group)
                        @php
                            $groupIndex = $loop->index;
                        @endphp

                        <section class="portal-drawer-group">
                            <button type="button" class="portal-drawer-group-toggle"
                                @click="
                                    activeGroup = activeGroup === {{ $groupIndex }}
                                        ? null
                                        : {{ $groupIndex }}
                                "
                                :class="{ 'is-active': activeGroup === {{ $groupIndex }} }"
                                :aria-expanded="(activeGroup === {{ $groupIndex }}).toString()" aria-expanded="false"
                                aria-controls="portal-drawer-group-{{ $groupIndex }}">
                                <span>{{ $group['title'] }}</span>
                                <span class="portal-drawer-chevron" aria-hidden="true">‹</span>
                            </button>

                            <div id="portal-drawer-group-{{ $groupIndex }}" class="portal-drawer-submenu"
                                x-show="activeGroup === {{ $groupIndex }}" style="display: none;">
                                @foreach ($group['items'] as $item)
                                    @if (!empty($item['children']))
                                        <details class="portal-drawer-nested">
                                            <summary>
                                                <span>{{ $item['title'] }}</span>
                                                <span aria-hidden="true">⌄</span>
                                            </summary>

                                            <div class="portal-drawer-nested-items">
                                                @foreach ($item['children'] as $child)
                                                    @if (is_array($child) && isset($child['route']))
                                                        <a href="{{ route($child['route']) }}" wire:navigate
                                                            @class([
                                                                'portal-drawer-item',
                                                                'is-current' => request()->routeIs($child['route']),
                                                            ])
                                                            @if (request()->routeIs($child['route'])) aria-current="page" @endif>
                                                            {{ $child['title'] }}
                                                        </a>
                                                    @else
                                                        <button type="button" class="portal-drawer-item"
                                                            title="این بخش هنوز متصل نشده است" disabled>
                                                            {{ is_array($child) ? $child['title'] : $child }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </details>
                                    @elseif (isset($item['route']))
                                        <a href="{{ route($item['route']) }}" @class([
                                            'portal-drawer-item',
                                            'is-current' => request()->routeIs($item['route']),
                                        ])
                                            @if (request()->routeIs($item['route'])) aria-current="page" @endif>
                                            {{ $item['title'] }}
                                        </a>
                                    @else
                                        <button type="button" class="portal-drawer-item"
                                            title="این بخش هنوز متصل نشده است" disabled>
                                            {{ $item['title'] }}
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
