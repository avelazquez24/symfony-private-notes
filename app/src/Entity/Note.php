<?php

namespace App\Entity;

use App\Repository\NoteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: NoteRepository::class)]
class Note
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column]
    private ?bool $isPublic = null;

    #[ORM\ManyToOne(inversedBy: 'notes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $privatePassword = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'note_related_note')]
    #[ORM\JoinColumn(name: 'note_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'related_note_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $relatedNotes;

    public function __construct()
    {
        $this->relatedNotes = new ArrayCollection();
    }

    #[Assert\Callback]
    public function validatePrivatePassword(ExecutionContextInterface $context): void
    {
        if ($this->isPublic) {
            if (null !== $this->privatePassword && '' !== $this->privatePassword) {
                $context->buildViolation('Une note publique ne peut pas avoir de mot de passe.')
                    ->atPath('privatePassword')
                    ->addViolation();
            }

            return;
        }

        $password = $this->privatePassword ?? '';

        if ('' === $password) {
            $context->buildViolation('Une note privée doit avoir un mot de passe.')
                ->atPath('privatePassword')
                ->addViolation();

            return;
        }

        $letterCount = preg_match_all('/[A-Za-z]/', $password);
        $digitCount = preg_match_all('/[0-9]/', $password);

        if (4 !== \strlen($password) || 2 !== $letterCount || 2 !== $digitCount) {
            $context->buildViolation('Le mot de passe doit contenir exactement 4 caractères : 2 lettres et 2 chiffres.')
                ->atPath('privatePassword')
                ->addViolation();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function isPublic(): ?bool
    {
        return $this->isPublic;
    }

    public function setIsPublic(bool $isPublic): static
    {
        $this->isPublic = $isPublic;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getPrivatePassword(): ?string
    {
        return $this->privatePassword;
    }

    public function setPrivatePassword(?string $privatePassword): static
    {
        $this->privatePassword = $privatePassword;

        return $this;
    }

    /**
     * @return Collection<int, Note>
     */
    public function getRelatedNotes(): Collection
    {
        return $this->relatedNotes;
    }

    public function addRelatedNote(Note $relatedNote): static
    {
        if ($relatedNote === $this) {
            return $this;
        }

        if (!$this->relatedNotes->contains($relatedNote)) {
            $this->relatedNotes->add($relatedNote);
        }

        return $this;
    }

    public function removeRelatedNote(Note $relatedNote): static
    {
        $this->relatedNotes->removeElement($relatedNote);

        return $this;
    }
}
