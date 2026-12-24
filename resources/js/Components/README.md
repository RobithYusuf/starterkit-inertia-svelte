# Components

All components are written for Svelte 5 (runes). They share a few conventions:

- Import with the `@` alias: `import Button from '@/Components/UI/Button.svelte'`.
- Icons are [Font Awesome Free](https://fontawesome.com/search?ic=free) classes, for example `fas fa-plus`.
- Events are callback props: `onclick`, `onchange`, `onclose`.
- Values are bindable: `bind:value`, `bind:checked`.
- Attributes that a component does not know, such as `autocomplete` or `data-*`, are passed on to the underlying element.
- `(bind)` in the tables below means that the prop supports `bind:`.

Contents: [UI](#ui), [Forms](#forms), [Dashboard](#dashboard), [Layouts](#layouts), [Helpers](#helpers)

## UI

### Button

```svelte
<Button icon="fas fa-plus" onclick={add}>Add</Button>
<Button href="/admin/users" variant="secondary">Users</Button>
<Button type="submit" loading={form.processing}>Save</Button>
```

| Prop                   | Default     | Description                                            |
| ---------------------- | ----------- | ------------------------------------------------------ |
| `variant`              | `'primary'` | `primary`, `secondary`, `success`, `danger`, `ghost`   |
| `size`                 | `'md'`      | `sm`, `md`, `lg`                                       |
| `type`                 | `'button'`  | `button`, `submit`, `reset`                            |
| `href`                 | `null`      | Renders an Inertia link                                |
| `external`             | `false`     | With `href`: a normal link that opens in a new tab     |
| `icon`, `iconPosition` | `null`      | Icon on the `left` or `right`                          |
| `loading`, `disabled`  | `false`     | A loading button shows a spinner and cannot be clicked |
| `class`                | `''`        | Extra classes                                          |

### Modal

A native `<dialog>`: it traps the focus, closes with Escape and returns the focus afterwards.

```svelte
<Modal show={isOpen} title="Edit" onclose={() => (isOpen = false)}>
    Content

    {#snippet footer()}
        <Button onclick={save}>Save</Button>
        <Button variant="secondary" onclick={() => (isOpen = false)}>Cancel</Button>
    {/snippet}
</Modal>
```

| Prop                                    | Default | Description                                       |
| --------------------------------------- | ------- | ------------------------------------------------- |
| `show`                                  | `false` | Visibility, controlled by the parent              |
| `onclose`                               |         | Called when the user wants to close the modal     |
| `title`, `size`                         | `'md'`  | Size: `sm`, `md`, `lg`, `xl`, `full`              |
| `closeOnEscape`, `closeOnClickOutside`  | `true`  | Ways to close it                                  |
| `showHeader`, `showClose`, `showFooter` | `true`  | Parts to show                                     |
| `scrollable`                            | `false` | Scroll the content instead of the whole dialog    |
| `header`, `footer`                      |         | Snippets. The first footer button is on the right |

### ConfirmModal

```svelte
<ConfirmModal
    show={showDelete}
    title="Delete user"
    message="This cannot be undone."
    confirmLabel="Delete"
    confirmType="danger"
    isLoading={deleting}
    onconfirm={destroy}
    oncancel={() => (showDelete = false)}
/>
```

`message` is plain text. Use the children for markup. `confirmType` is a `Button` variant.

### Alert and toasts

```svelte
<Alert variant="warning" title="Careful" message="This is permanent." dismissible />
```

`variant`: `info`, `success`, `warning`, `danger`. Use the children instead of `message` for markup.

Toasts are shown by the layouts. Flash messages from Laravel appear automatically, and you can add your own:

```js
import { alertStore } from '@/Stores/alertStore.svelte.js';

alertStore.success('Copied.');
alertStore.error('Something went wrong.', 10000);
alertStore.setPosition('bottom-right');
```

The position is `top-left`, `top-center` (default), `top-right`, `bottom-left`, `bottom-center` or `bottom-right`.

### Dropdown

```svelte
<Dropdown align="right">
    {#snippet trigger({ open })}
        <span>Options <i class="fas {open ? 'fa-chevron-up' : 'fa-chevron-down'}"></i></span>
    {/snippet}

    <DropdownItem href="/profile" icon="fas fa-user">Profile</DropdownItem>
    <DropdownItem variant="danger" onclick={remove}>Delete</DropdownItem>
</Dropdown>
```

### Card, CardAdvanced and StatCard

```svelte
<Card title="Users" subtitle="Last 30 days">
    {#snippet actions()}<Button size="sm">Export</Button>{/snippet}
    Content
</Card>

<StatCard
    label="Revenue"
    value="1,250"
    change="12%"
    changeType="positive"
    changeLabel="vs last month"
    icon="fas fa-coins"
/>
```

`Card` accepts classes in `padding` (`p-4`), `margin`, `shadow`, `rounded`, `border`, `background` and `className`. `CardAdvanced` adds `icon`, `image`, `action`, `variant`, and the `header` and `footer` snippets.

### Tabs and Accordion

```svelte
<Tabs items={[{ label: 'General', icon: 'fas fa-cog' }, 'Members']} bind:activeTab />
{#if activeTab === 0}...{/if}

<Accordion items={[{ title: 'Question', content: 'Answer' }]} multiple defaultOpen={[0]} />
```

`Tabs`: `variant` is `underline`, `pills` or `boxed`, `size` is `sm`, `md` or `lg`. `content` of an accordion item is a string or a snippet.

### Smaller components

| Component     | Props                                                                                                                               |
| ------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| `Avatar`      | `name` (initials), `src`, `size` (`xs` to `2xl`), `variant` (`circle`, `rounded`, `square`), `status` (`online`, `offline`, `busy`) |
| `AvatarGroup` | `avatars` (`{ name, src }`), `max`, `size`, `spacing`                                                                               |
| `Badge`       | `variant` (`default`, `primary`, `success`, `warning`, `danger`, `info`), `size`, `rounded`, `icon`, `removable`, `onremove`        |
| `Breadcrumb`  | `items` (`{ label, href }`), `separator`                                                                                            |
| `EmptyState`  | `icon`, `title`, `description`, `actionLabel`, `actionHref`, `actionIcon`, `onaction`                                               |
| `Pagination`  | `meta` (a Laravel paginator), `onpageChange(page)`                                                                                  |
| `Progress`    | `value`, `max`, `size`, `variant`, `label`, `showLabel`, `striped`, `animated`                                                      |
| `Skeleton`    | `variant`, `width`, `height`, `rounded`, `lines`, `animate`                                                                         |
| `Spinner`     | `size`, `variant`, `label` (for screen readers)                                                                                     |
| `Toggle`      | `checked` (bind), `label`, `labelPosition`, `size`, `disabled`, `onchange(checked)`                                                 |
| `Tooltip`     | `text`, `position` (`top`, `bottom`, `left`, `right`), `delay`                                                                      |

## Forms

The fields work with Inertia's `useForm`:

```svelte
<script>
    import { useForm } from '@inertiajs/svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Select from '@/Components/UI/Form/Select.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    const form = useForm({ title: '', category: '' });

    function submit(event) {
        event.preventDefault();
        form.post('/posts');
    }
</script>

<form onsubmit={submit} class="space-y-4">
    <TextInput label="Title" bind:value={form.title} error={form.errors.title} required />
    <Select
        label="Category"
        options={[{ value: 'news', label: 'News' }]}
        bind:value={form.category}
        error={form.errors.category}
    />
    <Button type="submit" loading={form.processing}>Save</Button>
</form>
```

Most fields accept `label`, `error`, `hint`, `required`, `disabled`, `id` and `name`. Fields with a `size` accept `sm`, `md` and `lg`.

| Component         | Value                                              | Other props                                                                                      |
| ----------------- | -------------------------------------------------- | ------------------------------------------------------------------------------------------------ |
| `TextInput`       | `value` (bind)                                     | `type`, `icon`, `iconPosition`, `size`, `readonly`, `trailing` snippet                           |
| `EmailInput`      | `value` (bind)                                     | Same as `TextInput`                                                                              |
| `PasswordInput`   | `value` (bind)                                     | Same as `TextInput`, `showStrength`, `autocomplete` (`current-password` by default)              |
| `Textarea`        | `value` (bind)                                     | `rows`, `maxlength`, `showCount`, `resize`, `readonly`                                           |
| `Select`          | `value` (bind)                                     | `options`, `placeholder`, `searchable`, `size`, `onchange(value, item)`                          |
| `MultiSelect`     | `value` (bind), an array                           | `options`, `placeholder`, `searchable`, `maxDisplay`, `size`, `onchange(value)`                  |
| `DatePicker`      | `value` (bind), `'YYYY-MM-DD'`                     | `minDate`, `maxDate`, `format` (display only), `size`, `onchange(value)`                         |
| `DateRangePicker` | `startDate`, `endDate` (bind), `'YYYY-MM-DD'`      | `minDate`, `maxDate`, `showPresets`, `size`, `onchange`                                          |
| `TagInput`        | `value` (bind), a comma separated string           | `suggestions`, `maxTags`, `allowDuplicates`, `validateTag(tag)`, `size`, `onchange`              |
| `RangeSlider`     | `value` (bind), a number                           | `min`, `max`, `step`, `showValue`, `showMinMax`, `onchange`                                      |
| `Checkbox`        | `checked` (bind)                                   | `label`, `description`, `indeterminate`, `size`, `onchange(checked)`                             |
| `RadioOption`     | `groupValue` (bind), and the `value` of the option | `name`, `title`, `description`, `icon`, `variant`                                                |
| `FileUpload`      | `onchange(files)`                                  | `accept`, `multiple`, `maxSize` in MB (5 by default). Always validate the file on the server too |
| `FormError`       | `errors` (`form.errors`) or a single `message`     | `title`, `className`                                                                             |

`options` are plain values, or `{ value, label, disabled }`.

`Field`, `Trigger`, `Listbox` and `Calendar` are the building blocks of these components. Use them for your own fields.

## Dashboard

### PageHeader

Sets the title of the page and of the browser tab. The breadcrumb to the dashboard is added for you.

```svelte
<PageHeader
    title="Edit Post"
    description="Change the content of the post"
    breadcrumbs={[{ label: 'Posts', href: '/admin/posts' }, { label: 'Edit' }]}
>
    {#snippet actions()}<Button>Publish</Button>{/snippet}
</PageHeader>
```

### DataTable

```svelte
<script>
    import DataTable from '@/Components/Dashboard/DataTable/DataTable.svelte';
    import TableAction from '@/Components/Dashboard/DataTable/TableAction.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';
    import { useTable } from '@/Utils/table.svelte.js';

    // posts: Post::paginate()->withQueryString(), filters: the current filters
    let { posts, filters, perPageOptions } = $props();

    const table = useTable('/admin/posts', () => filters);

    const columns = [
        { key: 'title', label: 'Title', sortable: true },
        { key: 'author.name', label: 'Author' },
        { key: 'status', label: 'Status', type: 'badge', badgeVariants: { published: 'success' } },
        { key: 'tags', label: 'Tags', type: 'tags' },
        { key: 'created_at', label: 'Created', type: 'date', sortable: true },
    ];
</script>

<TextInput type="search" aria-label="Search" bind:value={table.filters.search} oninput={table.search} />

<DataTable {columns} rows={posts} {table} {perPageOptions}>
    {#snippet cell(post, column)}
        {post.tags.join(', ')}
    {/snippet}

    {#snippet actions(post)}
        <TableAction icon="fas fa-edit" label="Edit {post.title}" href="/admin/posts/{post.id}/edit" />
    {/snippet}
</DataTable>
```

- Column types: `text`, `user`, `badge`, `status`, `date`, `number` and `currency`. Any other type, such as `tags` above, is rendered by the `cell` snippet.
- `rows` is a Laravel paginator or an array. Without `table` there is no sorting or pagination.
- After changing a filter that is not a search field, call `table.load()`.
- The server decides which columns can be sorted, see `UserController@index`.

### ColumnChart and BarList

```svelte
<ColumnChart data={[{ label: 'Jan 1', value: 12 }]} title="Orders per day" unit="orders" />
<BarList items={[{ label: 'Admin', value: 3 }]} />
```

Small charts for a single series of whole numbers. Use a chart library when you need more.

## Layouts

| Layout            | Used for                                                                        |
| ----------------- | ------------------------------------------------------------------------------- |
| `DashboardLayout` | Default for every page in `Pages/Dashboard`. The menu is in `navigation.js`     |
| `AuthLayout`      | A centered card with a `title` and `subtitle`                                   |
| `GuestLayout`     | Public pages, with an optional navigation (`showNav`) and footer (`showFooter`) |

```svelte
<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Welcome', subtitle: 'Nice to see you' }];
</script>
```

Use `Shared/PageTitle` to set the browser title on pages without `PageHeader` or `AuthLayout`.

## Helpers

| File                          | Exports                                                                                                     |
| ----------------------------- | ----------------------------------------------------------------------------------------------------------- |
| `Utils/auth.js`               | `currentUser`, `can`, `hasRole`, `isSuperAdmin`, `areaUrl`                                                  |
| `Utils/table.svelte.js`       | `useTable`                                                                                                  |
| `Utils/formatters.js`         | `formatNumber`, `formatCompactNumber`, `formatCurrency`, `formatPercentage`, `formatDate`, `formatFileSize` |
| `Utils/calendar.js`           | Dates as `'YYYY-MM-DD'` strings, without time zone surprises                                                |
| `Utils/floating.js`           | Attachment that places a panel next to its trigger                                                          |
| `Stores/alertStore.svelte.js` | `alertStore`                                                                                                |
| `Stores/themeStore.svelte.js` | `themeStore`, `themes`                                                                                      |
