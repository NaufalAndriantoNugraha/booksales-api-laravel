import { Head } from "@inertiajs/react";

interface Author {
    id: number;
    name: string;
    photo: string;
    bio: string;
}

interface Props {
    authors: Author[];
}

export default function Authors({ authors }: Props) {
    return (
        <>
            <Head title="Authors" />

            <div className="max-w-4xl mx-auto py-10 px-4">
                <h1 className="text-2xl font-bold mb-6">Daftar Author</h1>

                <table className="w-full text-sm border-collapse">
                    <thead>
                        <tr className="border-b text-left text-gray-500">
                            <th>#</th>
                            <th>Nama</th>
                            <th>Bio</th>
                        </tr>
                    </thead>
                    <tbody>
                        {authors.map((author) => (
                            <tr key={author.id} className="border-b">
                                <td className="py-3 text-gray-400">{author.id}</td>
                                <td className="py-3 font-medium">{author.name}</td>
                                <td className="py-3 text-gray-500">{author.bio}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}